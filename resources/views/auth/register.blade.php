@extends('layouts.app')

@section('title', 'Alumni Registration')

@section('content')
<div class="container registration">
    <div class="card shadow-lg mx-auto">
        <h3 class="text-center mb-3">Alumni Registration</h3>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('alumni.store') }}" method="POST" enctype="multipart/form-data" id="registrationForm">
            @csrf

            {{-- Personal Information --}}
            <div class="form-phase">
                <h5 class="text-success">Personal Information</h5>

                <div class="input-field">
                    <input type="text" id="first_name" name="first_name" value="{{ old('first_name') }}" placeholder=" " required>
                    <label for="first_name">First Name</label>
                </div>

                <div class="input-field">
                    <input type="text" id="middle_name" name="middle_name" value="{{ old('middle_name') }}" placeholder=" ">
                    <label for="middle_name">Middle Name (Optional)</label>
                </div>

                <div class="input-field">
                    <input type="text" id="last_name" name="last_name" value="{{ old('last_name') }}" placeholder=" " required>
                    <label for="last_name">Last Name</label>
                </div>

                <div class="input-field">
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder=" " required>
                    <label for="email">Email</label>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <label class="message mb-0">Click Next to Continue</label>
                    <button type="button" class="btn next-btn">Next &gt;</button>
                </div>
            </div>

            {{-- Additional Information --}}
            <div class="form-phase">
                <h5 class="text-success">Additional Information</h5>

                <div class="input-field">
                    <input type="text" id="student_number" name="student_number" value="{{ old('student_number') }}" placeholder=" ">
                    <label for="student_number">Student Number (Optional)</label>
                </div>

                <div class="input-field">
                    <input type="text" id="contact_number" name="contact_number" value="{{ old('contact_number') }}" placeholder=" ">
                    <label for="contact_number">Contact Number (Optional)</label>
                </div>

                <div class="input-field">
                    <input type="text" id="address" name="address" value="{{ old('address') }}" placeholder=" ">
                    <label for="address">Address (Optional)</label>
                </div>

                <div class="input-field">
                    <input type="email" id="email_alt" name="email_alt" value="{{ old('email_alt') }}" placeholder=" ">
                    <label for="email_alt">Alternate Email (Optional)</label>
                </div>

                <!-- <div class="input-field">
                    <textarea id="bio" name="bio" rows="3" placeholder=" ">{{ old('bio') }}</textarea>
                    <label for="bio">Short Bio (Optional)</label>
                </div> -->

                <div class="input-field">
                    <input type="file" id="profile_picture" name="profile_picture" accept="image/*">
                    <label for="profile_picture">Upload Profile Picture (Optional)</label>
                </div>

                <div class="d-flex justify-content-between">
                    <button type="button" class="btn prev-btn">&lt; Previous</button>
                    <button type="button" class="btn next-btn">Next &gt;</button>
                </div>
            </div>

            {{-- Academic Information --}}
            <div class="form-phase">
                <h5 class="text-success">Academic Information</h5>

                <div class="input-field">
                    <input type="text" id="course" name="course" value="{{ old('course') }}" placeholder=" " required>
                    <label for="course">Course / Program</label>
                </div>

                <div class="input-field">
                    <input type="text" id="batch_year" name="batch_year" value="{{ old('batch_year') }}" placeholder=" " required>
                    <label for="batch_year">Batch Year</label>
                </div>

                <div class="input-field">
                    <input type="text" id="organization" name="organization" value="{{ old('organization') }}" placeholder=" ">
                    <label for="organization">Department (Optional)</label>
                </div>

                <div class="d-flex justify-content-between">
                    <button type="button" class="btn prev-btn">&lt; Previous</button>
                    <button type="button" class="btn next-btn">Next &gt;</button>
                </div>
            </div>

            {{-- Employment Information --}}
            <div class="form-phase">
                <h5 class="text-success">Employment Information</h5>

                <div class="input-field">
                    <input type="text" id="employer" name="employer" value="{{ old('employer') }}" placeholder=" ">
                    <label for="employer">Employer (Optional)</label>
                </div>

                <div class="input-field">
                    <input type="text" id="position" name="position" value="{{ old('position') }}" placeholder=" ">
                    <label for="position">Current Position (Optional)</label>
                </div>

                <div class="input-field">
                    <select id="employment_status" name="employment_status" class="form-select">
                        <option value="" disabled selected>Select Employment Status</option>
                        <option value="employed" {{ old('employment_status') == 'employed' ? 'selected' : '' }}>Employed</option>
                        <option value="unemployed" {{ old('employment_status') == 'unemployed' ? 'selected' : '' }}>Unemployed</option>
                        <option value="self-employed" {{ old('employment_status') == 'self-employed' ? 'selected' : '' }}>Self-Employed</option>
                        <option value="others" {{ old('employment_status') == 'others' ? 'selected' : '' }}>Others</option>
                    </select>
                    <label for="employment_status">Employment Status (Optional)</label>
                </div>

                <div class="d-flex justify-content-between">
                    <button type="button" class="btn prev-btn">&lt; Previous</button>
                    <button type="button" class="btn next-btn">Next &gt;</button>
                </div>
            </div>

            {{-- Account Security --}}
            <div class="form-phase">
                <h5 class="text-success">Account Security</h5>

                <div class="input-field">
                    <input type="password" id="password" name="password" placeholder=" " required>
                    <label for="password">Password</label>
                </div>

                <div class="input-field">
                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder=" " required>
                    <label for="password_confirmation">Confirm Password</label>
                </div>

                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
                    <label class="form-check-label small" for="terms">
                        I agree to the <a href="#" target="_blank">Terms and Conditions</a>
                    </label>
                </div>

                <div class="d-flex justify-content-between">
                    <button type="button" class="btn prev-btn mt-4">&lt; Previous</button>
                    <button type="submit" class="btn mt-4">Register</button>
                </div>
            </div>
        </form>

        <p class="text-center mt-4">
            Already registered? <a href="{{ route('alumni.login') }}">Login here</a>
        </p>
    </div>
</div>
@endsection

@section('scripts')
<script src="{{ asset('js/alumni-registration.js') }}"></script>
@endsection
