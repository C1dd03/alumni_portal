<?php

namespace App\Services;

use App\Models\Organization;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\DB;

class OrganizationSubAdminService
{
    /**
     * Assign a sub-admin to an organization
     * Ensures both organization.admin_id and user.organization_id are synced
     */
    public function assignSubAdmin(Organization $organization, User $subAdmin): bool
    {
        return DB::transaction(function () use ($organization, $subAdmin) {
            // Update organization's admin_id
            $organization->update(['admin_id' => $subAdmin->id]);
            
            // Update sub-admin's organization_id
            $subAdmin->update(['organization_id' => $organization->id]);
            
            // Log the action
            ActivityLog::log(
                'assign_subadmin',
                "Assigned {$subAdmin->name} as admin of {$organization->name}",
                'Organization',
                $organization->id
            );
            
            return true;
        });
    }

    /**
     * Unassign a sub-admin from an organization
     * Ensures both relationships are properly cleared
     */
    public function unassignSubAdmin(Organization $organization): bool
    {
        return DB::transaction(function () use ($organization) {
            $subAdmin = $organization->admin;
            
            if (!$subAdmin) {
                return false;
            }
            
            $subAdminName = $subAdmin->name;
            
            // Clear sub-admin's organization_id
            $subAdmin->update(['organization_id' => null]);
            
            // Clear organization's admin_id
            $organization->update(['admin_id' => null]);
            
            // Log the action
            ActivityLog::log(
                'unassign_subadmin',
                "Unassigned {$subAdminName} from {$organization->name}",
                'Organization',
                $organization->id
            );
            
            return true;
        });
    }

    /**
     * Replace an organization's sub-admin with a new one
     * Handles unassigning the old and assigning the new sub-admin atomically
     */
    public function replaceSubAdmin(Organization $organization, User $newSubAdmin): bool
    {
        return DB::transaction(function () use ($organization, $newSubAdmin) {
            // Unassign the old sub-admin if exists
            if ($organization->admin_id) {
                $oldSubAdmin = $organization->admin;
                if ($oldSubAdmin) {
                    $oldSubAdmin->update(['organization_id' => null]);
                }
            }
            
            // Unassign new sub-admin from their previous organization if exists
            if ($newSubAdmin->organization_id) {
                $oldOrganization = Organization::find($newSubAdmin->organization_id);
                if ($oldOrganization) {
                    $oldOrganization->update(['admin_id' => null]);
                }
            }
            
            // Assign the new sub-admin
            $organization->update(['admin_id' => $newSubAdmin->id]);
            $newSubAdmin->update(['organization_id' => $organization->id]);
            
            // Log the action
            ActivityLog::log(
                'replace_subadmin',
                "Assigned {$newSubAdmin->name} as new admin of {$organization->name}",
                'Organization',
                $organization->id
            );
            
            return true;
        });
    }

    /**
     * Verify that organization-subadmin relationships are in sync
     * Returns array of inconsistencies found
     */
    public function verifySync(): array
    {
        $inconsistencies = [];

        // Check for organizations with admin_id but sub-admin doesn't point back
        $organizations = Organization::whereNotNull('admin_id')->with('admin')->get();
        foreach ($organizations as $org) {
            if ($org->admin && $org->admin->organization_id !== $org->id) {
                $inconsistencies[] = [
                    'type' => 'organization_mismatch',
                    'organization_id' => $org->id,
                    'organization_name' => $org->name,
                    'admin_id' => $org->admin_id,
                    'admin_org_id' => $org->admin->organization_id,
                ];
            }
        }

        // Check for sub-admins with organization_id but organization doesn't point back
        $subAdmins = User::where('role', 'sub_admin')
            ->whereNotNull('organization_id')
            ->with('organization')
            ->get();
            
        foreach ($subAdmins as $subAdmin) {
            if ($subAdmin->organization && $subAdmin->organization->admin_id !== $subAdmin->id) {
                $inconsistencies[] = [
                    'type' => 'subadmin_mismatch',
                    'user_id' => $subAdmin->id,
                    'user_name' => $subAdmin->name,
                    'user_org_id' => $subAdmin->organization_id,
                    'org_admin_id' => $subAdmin->organization->admin_id,
                ];
            }
        }

        return $inconsistencies;
    }

    /**
     * Fix all sync inconsistencies
     * Returns count of fixes applied
     */
    public function fixAllInconsistencies(): int
    {
        $fixCount = 0;
        $inconsistencies = $this->verifySync();

        foreach ($inconsistencies as $issue) {
            if ($issue['type'] === 'organization_mismatch') {
                // Organization points to sub-admin, fix the sub-admin's organization_id
                $subAdmin = User::find($issue['admin_id']);
                if ($subAdmin) {
                    $subAdmin->update(['organization_id' => $issue['organization_id']]);
                    $fixCount++;
                }
            } elseif ($issue['type'] === 'subadmin_mismatch') {
                // Sub-admin points to organization, fix the organization's admin_id
                $organization = Organization::find($issue['user_org_id']);
                if ($organization) {
                    $organization->update(['admin_id' => $issue['user_id']]);
                    $fixCount++;
                }
            }
        }

        if ($fixCount > 0) {
            ActivityLog::log(
                'fix_sync_inconsistencies',
                "Fixed {$fixCount} organization-subadmin sync inconsistencies"
            );
        }

        return $fixCount;
    }
}
