@extends('layouts.app')
@section('content')
{{--    @if ($errors->any())--}}
{{--        <div class="alert alert-danger">--}}
{{--            <ul>--}}
{{--                @foreach ($errors->all() as $error)--}}
{{--                    <li>{{ $error }}</li>--}}
{{--                @endforeach--}}
{{--            </ul>--}}
{{--        </div>--}}
{{--    @endif--}}
<form action="{{ route('website-survey.store') }}" method="post" enctype="multipart/form-data">
    @csrf

    <!-- Concern Details Section -->
    <div class="form-group">
        <h3 class="text-success">Concern Details</h3>
        <div class="row">
            <div class="col-md-6">
                <label for="concern_name">Concern Name:<span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="concern_name" name="concern_name" value="{{ old('concern_name') }}" required>
                @error('concern_name')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6">
                <label for="concern_type">Concern Type:</label>
                <select class="form-control" id="concern_type" name="concern_type" value="{{ old('concern_type') }}" required>
                    <option value="education" {{ old('concern_type') == 'education' ? 'selected' : '' }}>Education</option>
                    <option value="investment" {{ old('concern_type') == 'investment' ? 'selected' : '' }}>Investment</option>
                    <option value="ict" {{ old('concern_type') == 'ict' ? 'selected' : '' }}>ICT</option>
                    <option value="health" {{ old('concern_type') == 'health' ? 'selected' : '' }}>Health</option>
                    <option value="others" {{ old('concern_type') == 'others' ? 'selected' : '' }}>Others</option>
                </select>
                @error('concern_type')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6">
                <label for="concern_about">About the Concern:<span class="text-danger">*</span></label>
                <textarea name="concern_about" class="form-control" id="concern_about" rows="3" required>{{ old('concern_about') }}</textarea>
                @error('concern_about')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6">
                <label for="concern_mission">Concern Mission:<span class="text-danger">*</span></label>
                <textarea class="form-control" id="concern_mission" name="concern_mission" rows="3" required>{{ old('concern_mission') }}</textarea>
                @error('concern_mission')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6">
                <label for="concern_vision">Concern Vision:<span class="text-danger">*</span></label>
                <textarea class="form-control" id="concern_vision" name="concern_vision" rows="3" required>{{ old('concern_vision') }}</textarea>
                @error('concern_vision')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6">
                <label for="concern_address">Concern Address:</label>
                <textarea class="form-control" id="concern_address" name="concern_address" rows="3" required>{{ old('concern_address') }}</textarea>
                @error('concern_address')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <h5>Concern Head Information</h5>
        <div class="row">
            <div class="col-md-4">
                <label for="concern_head_name">Name:<span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="concern_head_name" name="concern_head_name" value="{{ old('concern_head_name') }}" required>
                @error('concern_head_name')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-4">
                <label for="concern_head_email">Email:<span class="text-danger">*</span></label>
                <input type="email" class="form-control" id="concern_head_email" name="concern_head_email" value="{{ old('concern_head_email') }}" required>
                @error('concern_head_email')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-4">
                <label for="concern_head_phone">Mobile Number:<span class="text-danger">*</span></label>
                <input type="tel" class="form-control" id="concern_head_phone" name="concern_head_phone" value="{{ old('concern_head_phone') }}" required>
                @error('concern_head_phone')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <h5>Website & Contact Person </h5>
        <div class="row">
            <div class="col-md-4">
                <label for="website_link">Website Link:</label>
                <input type="url" class="form-control" id="website_link" name="website_link" value="{{ old('website_link') }}" required>
                @error('website_link')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-4">
                <label for="contact_person">Contact Person Name:<span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="contact_person" name="contact_person" value="{{ old('contact_person') }}" required>
                @error('contact_person')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-4">
                <label for="contact_email">Email:<span class="text-danger">*</span></label>
                <input type="email" class="form-control" id="contact_email" name="contact_email" value="{{ old('contact_email') }}" required>
                @error('contact_email')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-4">
                <label for="contact_mobile">Mobile:<span class="text-danger">*</span></label>
                <input type="tel" class="form-control" id="contact_mobile" name="contact_mobile" value="{{ old('contact_mobile') }}" required>
                @error('contact_mobile')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-4">
                <label for="designation">Designation:<span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="designation" name="designation" value="{{ old('designation') }}" required>
                @error('designation')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

    </div>


    <!-- Technology Stack Section -->
    <div class="form-group">
        <h3 class="text-success">Technology Stack</h3>
        <div class="row">
            <div class="col-md-4">
                <label for="tech_language">Development Language:<span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="tech_language" name="tech_language" placeholder="PHP, Java, Python, .Net, etc" value="{{ old('tech_language') }}" required>
                @error('tech_language')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-4">
                <label for="tech_framework">Framework:<span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="tech_framework" name="tech_framework" placeholder="Laravel, CodeIgniter, Django, WordPress, etc" value="{{ old('tech_framework') }}" required>
                @error('tech_framework')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-4">
                <label for="tech_frontend">Frontend:<span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="tech_frontend" name="tech_frontend" placeholder="React, Vue, Blade, Template, Custom HTML, etc" value="{{ old('tech_frontend') }}" required>
                @error('tech_frontend')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label for="hosting_type">Hosting Type:<span class="text-danger">*</span></label>
                <select class="form-control" id="hosting_type" name="hosting_type" required>
                    <option value="">Select Any One</option>
                    <option value="cPanel" @if(old('hosting_type') == 'cPanel') selected @endif>cPanel</option>
                    <option value="shared" @if(old('hosting_type') == 'shared') selected @endif>Shared</option>
                    <option value="vps" @if(old('hosting_type') == 'vps') selected @endif>VPS</option>
                    <option value="dedicated" @if(old('hosting_type') == 'dedicated') selected @endif>Dedicated</option>
                    <option value="cloud" @if(old('hosting_type') == 'cloud') selected @endif>Cloud</option>
                    <option value="others" @if(old('hosting_type') == 'others') selected @endif>Others</option>
                </select>
                @error('hosting_type')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-4">
                <label for="os_name_version">Operating System Name & Version:</label>
                <input type="text" class="form-control" id="os_name_version" name="os_name_version" placeholder="Ubuntu-24, Santos-7, etc" value="{{ old('os_name_version') }}">
            </div>
            <div class="col-md-4">
                <label for="database_name">Database Name & Version:</label>
                <input type="text" class="form-control" id="database_name" name="database_name" placeholder="MySQL-8.1, PostgreSQL-14.0, etc" value="{{ old('database_name') }}">
            </div>
        </div>
    </div>

    <!-- Website Importance and Satisfaction Section -->
    <div class="form-group">
        <h3 class="text-success">Website Importance and Satisfaction</h3>

        <!-- Is a website essential for your business? -->
        <div class="row">
            <div class="col-md-6">
                <label>Is a website essential for your business?<span class="text-danger">*</span></label><br>
                <input type="radio" name="website_essential" value="yes" id="websiteEssentialYes"
                       @if(old('website_essential') == 'yes') checked @endif required> Yes
                <input type="radio" name="website_essential" value="no" id="websiteEssentialNo"
                       @if(old('website_essential') == 'no') checked @endif> No

                @error('website_essential')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label>Are you satisfied with the design of your website?<span class="text-danger">*</span></label><br>
                <input type="radio" name="website_design_satisfaction" value="yes" id="websiteDesignSatisfactionYes"
                       @if(old('website_design_satisfaction') == 'yes') checked @endif required> Yes
                <input type="radio" name="website_design_satisfaction" value="no" id="websiteDesignSatisfactionNo"
                       @if(old('website_design_satisfaction') == 'no') checked @endif> No
                @error('website_design_satisfaction')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label>Are you satisfied with the functionality of your website?<span class="text-danger">*</span></label><br>
                <input type="radio" name="website_functional_satisfaction" value="yes" id="websiteFunctionalSatisfactionYes"
                       @if(old('website_functional_satisfaction') == 'yes') checked @endif required> Yes
                <input type="radio" name="website_functional_satisfaction" value="no" id="websiteFunctionalSatisfactionNo"
                       @if(old('website_functional_satisfaction') == 'no') checked @endif> No
                @error('website_functional_satisfaction')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label>Are the functional activities of your website sufficient?<span class="text-danger">*</span></label><br>
                <input type="radio" name="website_functionality_sufficient" value="yes" id="websiteFunctionalitySatisfactionYes"
                       @if(old('website_functionality_sufficient') == 'yes') checked @endif required> Yes
                <input type="radio" name="website_functionality_sufficient" value="no" id="websiteFunctionalitySatisfactionNo"
                       @if(old('website_functionality_sufficient') == 'no') checked @endif> No
                @error('website_functionality_sufficient')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Explanation Section (Why Yes/No) -->
        <div class="row">
            <div class="col-md-12">
                <label for="explanation">Please explain the reasons for your choice (Yes or No) in detail, and describe them in points:<span class="text-danger">*</span></label>
                <textarea class="form-control" id="explanation" name="explanation" rows="4" placeholder="Explain your reasoning here..." required>{{ old('explanation') }}</textarea>
                @error('explanation')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>


    <!-- Automation and Centralization Section -->
    <div class="form-section">
        <h3 class="text-success">Automation and Centralization</h3>

        <div class="row">
            <!-- Centralized System -->
            <div class="col-md-6">
                <label>Would a centralized system improve your workflow?<span class="text-danger">*</span></label><br>
                <input type="radio" name="centralized_system" value="yes" id="centralizedYes"
                       @if(old('centralized_system') == 'yes') checked @endif required> Yes
                <input type="radio" name="centralized_system" value="no" id="centralizedNo"
                       @if(old('centralized_system') == 'no') checked @endif> No
                @error('centralized_system')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <!-- Centralized System Improvement -->
            <div class="col-md-6">
                <label for="centralized_improvement">If yes, in what ways?</label><br>
                <textarea class="form-control" id="centralized_improvement" name="centralized_improvement" rows="3">{{ old('centralized_improvement') }}</textarea>
                @error('centralized_improvement')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- API Development -->
            <div class="col-md-6">
                <label>Can you develop an API to present data from your system to the central website?<span class="text-danger">*</span></label><br>
                <input type="radio" name="api_development" value="yes" id="apiYes"
                       @if(old('api_development') == 'yes') checked @endif required> Yes
                <input type="radio" name="api_development" value="no" id="apiNo"
                       @if(old('api_development') == 'no') checked @endif> No
                @error('api_development')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6">
                <label>Do you want to update your concern's content yourself in the centralized system?<span class="text-danger">*</span></label><br>
                <input type="radio" name="content_update_by_user" value="yes" id="contentUpdateYes"
                       @if(old('content_update_by_user') == 'yes') checked @endif required> Yes
                <input type="radio" name="content_update_by_user" value="no" id="contentUpdateNo"
                       @if(old('content_update_by_user') == 'no') checked @endif> No
                @error('content_update_by_user')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Content Management by Central Team -->
            <div class="col-md-6">
                <label>Do you want the content to be managed by the central team?<span class="text-danger">*</span></label><br>
                <input type="radio" name="content_management_by_central_team" value="yes" id="contentManagementYes"
                       @if(old('content_management_by_central_team') == 'yes') checked @endif required> Yes
                <input type="radio" name="content_management_by_central_team" value="no" id="contentManagementNo"
                       @if(old('content_management_by_central_team') == 'no') checked @endif> No
                @error('content_management_by_central_team')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>



            <!-- Automation Tasks -->
            <div class="col-md-6">
                <label for="automation_tasks">Which website management tasks do you believe could be automated?<span class="text-danger">*</span></label><br>
                <textarea class="form-control" id="automation_tasks" name="automation_tasks" rows="3" required>{{ old('automation_tasks') }}</textarea>
                @error('automation_tasks')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

        </div>
    </div>

    <!-- Automation and Centralization Section -->


    <div class="form-section">
        <h3 class="text-success">Challenges and Limitations</h3>

        <div class="row">
            <div class="col-md-6">
                <label>Are there any recurring issues with the current systems that impact productivity or website performance?<span class="text-danger">*</span></label>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="recurring_issues" id="recurringIssuesYes" value="yes"
                           @if(old('recurring_issues') == 'yes') checked @endif required>
                    <label class="form-check-label" for="recurringIssuesYes">Yes</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="recurring_issues" id="recurringIssuesNo" value="no"
                           @if(old('recurring_issues') == 'no') checked @endif required>
                    <label class="form-check-label" for="recurringIssuesNo">No</label>
                </div>
                @error('recurring_issues')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="issue_details">If yes, please provide details:</label>
                <textarea class="form-control" id="issue_details" name="issue_details" rows="3">{{ old('issue_details') }}</textarea>
                @error('issue_details')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-12">
                <label for="challenges">What are the biggest challenges you face with current website management?<span class="text-danger">*</span></label>
                <textarea class="form-control" id="challenges" name="challenges" rows="3" required>{{ old('challenges') }}</textarea>
                @error('challenges')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

        </div>
    </div>



    <!-- Branding and Future Plans Section -->
    <div class="form-section">
        <h3 class="text-success">Branding and Future Plans</h3>

        <div class="row">
            <!-- Unique Template Format -->
            <!-- Unique Template Format -->
            <div class="col-md-6">
                <label>Do you follow a unique template format for your website?<span class="text-danger">*</span></label><br>
                <input type="radio" name="unique_template" value="yes" id="uniqueTemplateYes"
                       @if(old('unique_template') == 'yes') checked @endif required> Yes
                <input type="radio" name="unique_template" value="no" id="uniqueTemplateNo"
                       @if(old('unique_template') == 'no') checked @endif> No

                @error('unique_template')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Template Structure -->
            <div class="col-md-6">
                <label for="template_structure">If yes, describe your template structure:</label><br>
                <textarea class="form-control" id="template_structure" name="template_structure" rows="3">{{ old('template_structure') }}</textarea>
            </div>


            <!-- Website Highlights -->
            <div class="col-md-6">
                <label>Is your website highlighting all Products, Services, Solutions, Pricing, and Offers?<span class="text-danger">*</span></label><br>

                <input type="radio" name="website_highlights" value="yes" id="websiteHighlightYes"
                       @if(old('website_highlights') == 'yes') checked @endif required> Yes
                <input type="radio" name="website_highlights" value="no" id="websiteHighlightNo"
                       @if(old('website_highlights') == 'no') checked @endif> No

                @error('website_highlights')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Website Improvement Needs -->
            <div class="col-md-6">
                <label for="improvementsNeeded">If no, what improvements are needed?</label><br>
                <textarea class="form-control" id="improvementsNeeded" name="improvementsNeeded" rows="3">{{ old('improvementsNeeded') }}</textarea>
            </div>


            <!-- Centralized Platform Support -->
            <div class="col-md-6">
                <label>Do you support a centralized platform (minimum information display) for all Daffodil Family websites?<span class="text-danger">*</span></label><br>

                <input type="radio" name="centralized_platform" value="yes" id="centralizedPlatformYes"
                       {{ old('centralized_platform') == 'yes' ? 'checked' : '' }} required> Yes

                <input type="radio" name="centralized_platform" value="no" id="centralizedPlatformNo"
                    {{ old('centralized_platform') == 'no' ? 'checked' : '' }}> No

                @error('centralized_platform')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Reasons Against Centralized Platform -->
            <div class="col-md-6">
                <label for="platform_reasons">If no, reasons:</label><br>
                <textarea class="form-control" id="platform_reasons" name="platform_reasons"  rows="3">{{ old('platform_reasons') }}</textarea>
            </div>

            <!-- Desired Features -->
            <div class="col-md-6">
                <label for="desired_features">What features would you like to see in a new, unified website management system?</label><br>
                <textarea class="form-control" id="desired_features" name="desired_features" rows="3">{{ old('desired_features') }}</textarea>
            </div>
            <!-- Representation of Needs -->
            <div class="col-md-6">
                <label for="needs_representation">How can we better represent your needs through this system?</label><br>
                <textarea class="form-control" id="needs_representation" name="needs_representation" rows="3">{{ old('needs_representation') }}</textarea>
            </div>
        </div>
    </div>

    <!-- SEO Analysis Section -->
    <div class="form-section">
        <h3 class="text-success">SEO Analysis</h3>
        <div class="form-group">
            <label for="seoAudit">Please go to <a href="https://www.thehoth.com/seo-audit-tool/" id="seoAudit" target="_blank">This URL </a>and fill up the forms. After that, click the "Run Report" button and upload the generated PDF file below.</label>

        </div>
        <div class="form-group">
            <label for="seo_report_path">Upload SEO Report:</label>
            <input type="file" class="form-control" id="seo_report_path" name="seo_report_path">
            @error('seo_report_path')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="form-section">
        <!-- Team Members Section -->
        <h3 class="text-success">Resource Utilization</h3>
        <div class="form-group">
            <label for="team_count">How many team members manage websites?</label>
            <input type="number" class="form-control mb-3" id="team_count" name="team_count" min="1" oninput="generateFields()" value="{{ old('team_count') }}" required>
            @error('team_count')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <div id="team_members"></div>
        </div>
    </div>
    <!-- Additional Suggestions Section -->
    <div class="form-section">
        <h3 class="text-success">Additional Suggestions</h3>
        <div class="form-group">
            <label for="additional_suggestions">Additional suggestions to improve website management across Daffodil Family:</label>
            <textarea class="form-control" id="additional_suggestions" name="additional_suggestions" rows="3">{{ old('additional_suggestions') }}</textarea>
        </div>
    </div>

    <!-- Submit Button -->
    <button type="submit" class="btn btn-primary mt-3">Submit</button>
</form>
@endsection
@push('styles')

    <style>
        h5{padding: 15px 0px}
        .form-group{ padding: 25px 0px;}
        label{padding: 10px 0px}
        .text-success{ padding-top: 20px}
        form{ margin-bottom: 30px}
        .invalid-feedback {
            display: block; /* Ensure the error message is shown */
        }
    </style>
@endpush
@push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // Function to update the first question based on the second question
            function updateContentUpdate() {
                if ($('input[name="content_management_by_central_team"]:checked').val() === 'yes') {
                    // If the second question is "Yes", automatically select "No" for the first question
                    $('input[name="content_update_by_user"][value="no"]').prop('checked', true);
                } else if ($('input[name="content_management_by_central_team"]:checked').val() === 'no') {
                    // If the second question is "No", automatically select "Yes" for the first question
                    $('input[name="content_update_by_user"][value="yes"]').prop('checked', true);
                }
            }

            // Call the function to set the initial state based on the second question
            updateContentUpdate();

            // Update the first question when the second question changes
            $('input[name="content_management_by_central_team"]').on('change', function() {
                updateContentUpdate();
            });

            // Function to update the second question based on the first question
            function updateContentManagement() {
                if ($('input[name="content_update_by_user"]:checked').val() === 'yes') {
                    // If the first question is "Yes", automatically select "No" for the second question
                    $('input[name="content_management_by_central_team"][value="no"]').prop('checked', true);
                } else if ($('input[name="content_update_by_user"]:checked').val() === 'no') {
                    // If the first question is "No", automatically select "Yes" for the second question
                    $('input[name="content_management_by_central_team"][value="yes"]').prop('checked', true);
                }
            }

            // Call the function to set the initial state based on the first question
            updateContentManagement();

            // Update the second question when the first question changes
            $('input[name="content_update_by_user"]').on('change', function() {
                updateContentManagement();
            });
        });
    </script>


    <script>
        function generateFields() {
            let memberCount = document.getElementById("team_count").value;
            let container = document.getElementById("team_members");
            container.innerHTML = ""; // Clear previous inputs

            for (let i = 1; i <= memberCount; i++) {
                let memberDiv = document.createElement("div");
                memberDiv.classList.add("border", "p-3", "mb-3", "rounded");

                memberDiv.innerHTML = `
                <h5 class="text-primary">Team Member ${i}</h5>
                <div class="row">
                    <div class="col-md-4">
                        <label class="form-label">Name:</label>
                        <input type="text" class="form-control" value="Milton" name="member_name_${i}" value="{{ old('concern_name') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Email:</label>
                        <input type="email" class="form-control" value="web3@gmail.com" name="member_email_${i}" value="{{ old('concern_name') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Contact Number:</label>
                        <input type="text" class="form-control" value="321025" name="member_contact_${i}" value="{{ old('concern_name') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Designation:</label>
                        <input type="text" class="form-control" value="web developer" name="member_designation_${i}" value="{{ old('concern_name') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Department:</label>
                        <input type="text" class="form-control" value="Department" name="member_department_${i}" value="{{ old('concern_name') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Skills:</label>
                        <input type="text" class="form-control" value="php,python,laravel,codeigniter,wordpress" name="member_skills_${i}" placeholder="PHP, Laravel, SEO...">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Contract Type:</label>
                        <select class="form-select" name="member_contract_${i}">
                            <option value="full_time">Full-Time</option>
                            <option value="contractual">Contractual</option>
                            <option value="internship">Internship</option>
                                <option value="internship">Internship</option>
                            <option value="freelancing">Freelancing</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Hours spent per week:</label>
                        <input type="number" class="form-control" value="40" name="member_hours_${i}" min="1">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Salary:</label>
                        <input type="number" class="form-control" value="5000" name="member_salary_${i}" min="0" placeholder="Enter salary">
                    </div>
                      <div class="col-md-6">
                        <label class="form-label">Role in Website:</label>
                        <select class="form-select" name="member_role_${i}[]" multiple>
                            <option value="developer">Developer</option>
                            <option value="designer">Designer</option>
                            <option value="content_manager">Content Manager</option>
                            <option value="editor">Editor</option>
                            <option value="seo">SEO Engineer</option>
                        </select>
                        <small>Select multiple roles by holding Ctrl (Windows) or Command (Mac)</small>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Responsibility:</label>
                        <textarea class="form-control" name="member_responsibility_${i}" rows="2" placeholder="Describe responsibilities">Responsibility</textarea>
                    </div>
                </div>
            `;
                container.appendChild(memberDiv);
            }
        }
    </script>
@endpush
