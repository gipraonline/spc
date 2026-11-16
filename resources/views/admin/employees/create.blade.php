@extends('layouts.app')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
    href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
    rel="stylesheet">
@endpush

@section('content')
<style>
/* ===== Add / Edit Employee — same visual language as the Employee Records module ===== */
.employee-page.efp {
    --brand: #17694a;
    --brand-strong: #0e3d26;
    --brand-ink: #08301e;
    --brand-bright: #1b6b49;
    --brand-glow: rgba(14, 61, 38, .35);
    --brand-soft: #e7efe9;
    --brand-softer: #f4f7f4;
    --line: rgba(14, 61, 38, 0.13);
    --line-soft: rgba(14, 61, 38, 0.07);
    --text: #101a14;
    --text-muted: #6e7a71;
    --bad: #C23A3A;
    --shadow-sm: 0 1px 2px rgba(8, 46, 29, .05);
    --font-head: 'Plus Jakarta Sans', sans-serif;
    --font-body: 'Plus Jakarta Sans', sans-serif;
    padding: 24px clamp(16px, 3vw, 32px) 8px;
    font-family: var(--font-body);
    color: var(--text);
}

/* Page heading */
.efp .employee-page-heading { margin-bottom: 18px; }
.efp .employee-page-heading h2 {
    margin: 0;
    font-family: var(--font-head);
    font-weight: 600;
    font-size: 21px;
    color: var(--brand-ink);
    display: flex;
    align-items: center;
    gap: 10px;
}
.efp .employee-page-heading h2 i {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    background: var(--brand-soft);
    color: var(--brand);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
}
.efp .employee-page-heading p { margin: 5px 0 0; color: var(--text-muted); font-size: 13px; }

/* Split card */
.efp-card {
    display: grid;
    grid-template-columns: 300px minmax(0, 1fr);
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 18px;
    overflow: hidden;
    box-shadow: var(--shadow-sm);
    margin-bottom: 24px;
}

/* Left panel */
.efp-side {
    background: linear-gradient(160deg, #0e3d26 0%, #0e3d26 55%, #17694a 125%);
    color: #fff;
    padding: 28px 22px;
}
.efp-side-inner { position: sticky; top: 24px; }
.efp-side-ico {
    width: 46px;
    height: 46px;
    border-radius: 14px;
    background: rgba(255, 255, 255, .14);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    margin-left: 4px;
}
.efp-side h3 {
    margin: 16px 4px 6px;
    font-family: var(--font-head);
    font-size: 20px;
    font-weight: 600;
    line-height: 1.25;
    color: #fff;
    word-break: break-word;
}
.efp-side p { margin: 0 4px; font-size: 13px; line-height: 1.55; color: rgba(255, 255, 255, .78); }
.efp-steps { margin-top: 22px; display: grid; gap: 2px; }
.efp-step {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 8px 10px;
    border-radius: 10px;
    font-size: 13px;
    color: rgba(255, 255, 255, .9);
    text-decoration: none;
}
.efp-step:hover { background: rgba(255, 255, 255, .09); color: #fff; }
.efp-step .num {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: rgba(255, 255, 255, .16);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    font-weight: 600;
    flex-shrink: 0;
}

/* Form body */
.efp-body { padding: 26px 30px 0; background: #fff; min-width: 0; margin: 0; }
.efp-note {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    background: var(--brand-softer);
    border: 1px solid var(--line-soft);
    color: var(--brand-ink);
    border-radius: 12px;
    padding: 11px 14px;
    font-size: 12.5px;
    line-height: 1.5;
    margin-bottom: 22px;
}
.efp-note i { color: var(--brand); font-size: 16px; margin-top: 1px; }
.efp-alert {
    background: #FBE7E4;
    border: 1px solid rgba(194, 58, 58, .25);
    color: #942B2B;
    border-radius: 12px;
    padding: 11px 14px 11px 18px;
    font-size: 12.5px;
    margin-bottom: 22px;
}
.efp-alert ul { margin: 0; padding-left: 16px; }

.efp-section {
    display: flex;
    align-items: center;
    gap: 8px;
    font-family: var(--font-head);
    font-size: 12px;
    font-weight: 600;
    letter-spacing: .08em;
    text-transform: uppercase;
    color: var(--brand);
    margin: 4px 0 14px;
    scroll-margin-top: 20px;
}
.efp-section i { font-size: 16px; }
.efp-section::after { content: ''; flex: 1; height: 1px; background: var(--line-soft); }

.efp-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px 18px;
    margin-bottom: 26px;
}
.efp-field { min-width: 0; }
.efp-field.full { grid-column: 1 / -1; }
.efp-field > label {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12.5px;
    font-weight: 600;
    color: #3f4a43;
    margin-bottom: 6px;
}
.efp-field > label i { color: var(--brand); font-size: 15px; }

.efp-field .form-control,
.efp-field .form-select {
    height: 42px;
    border: 1px solid var(--line);
    border-radius: 12px;
    padding: 0 12px;
    font-family: var(--font-body);
    font-size: 13.5px;
    font-weight: 400;
    color: var(--text);
    background-color: #fbfdfb;
    box-shadow: none;
    transition: border-color .2s, box-shadow .2s, background-color .2s;
}
.efp-field .form-select { padding-right: 34px; }
.efp-field textarea.form-control { height: auto; min-height: 92px; padding: 10px 12px; resize: vertical; }
.efp-field .form-control::placeholder { color: #97a299; }
.efp-field .form-control:focus,
.efp-field .form-select:focus {
    border-color: var(--brand-bright);
    background-color: #fff;
    box-shadow: 0 0 0 3.5px rgba(14, 61, 38, .14);
    outline: 0;
}
.efp-field .form-control:disabled,
.efp-field .form-control[readonly] {
    background-color: #F1F5F2;
    color: var(--text-muted);
    cursor: not-allowed;
}
.efp-field .form-control.is-invalid,
.efp-field .form-select.is-invalid { border-color: var(--bad); }
.efp-hint { display: block; margin-top: 5px; font-size: 11.5px; color: var(--text-muted); }
.efp-err { margin-top: 5px; font-size: 12px; }

/* Footer */
.efp-foot {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    padding: 16px 0 22px;
    border-top: 1px solid var(--line-soft);
}
.efp-hint-secure {
    margin-right: auto;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    color: var(--text-muted);
}
.efp-btn {
    height: 41px;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 0 18px;
    border-radius: 12px;
    font-family: var(--font-body);
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    text-decoration: none;
    border: 1px solid transparent;
    line-height: 1;
}
.efp-btn-secondary { background: var(--brand-softer); color: var(--brand); border-color: var(--line); }
.efp-btn-secondary:hover { background: var(--brand-soft); color: var(--brand-strong); }
.efp-btn-primary {
    background: linear-gradient(135deg, #1b6b49, #0e3d26);
    color: #fff;
    box-shadow: 0 10px 20px -10px var(--brand-glow);
}
.efp-btn-primary:hover { filter: brightness(1.07); color: #fff; }

@media (max-width: 992px) {
    .efp-card { grid-template-columns: 1fr; }
    .efp-side { padding: 22px 20px; }
    .efp-side-inner { position: static; }
    .efp-steps { grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); }
}
@media (max-width: 640px) {
    .efp-grid { grid-template-columns: 1fr; }
    .efp-body { padding: 20px 18px 0; }
}
</style>

<div class="employee-page efp">
    <div class="employee-page-heading">
        <h2><i class="ti ti-user-plus"></i>Add employee</h2>
        <p>Fill in the details below to add a new employee.</p>
    </div>

    <div class="efp-card">
        <aside class="efp-side">
            <div class="efp-side-inner">
                <div class="efp-side-ico"><i class="ti ti-user-plus"></i></div>
                <h3>Onboard a teammate</h3>
                <p>Create the employee record with identity, role and bank details.</p>
                <div class="efp-steps">
                    <a href="#sec-identification" class="efp-step"><span class="num">1</span>Identification</a>
                    <a href="#sec-personal" class="efp-step"><span class="num">2</span>Personal & HR details</a>
                    <a href="#sec-role" class="efp-step"><span class="num">3</span>Role & assignment</a>
                    <a href="#sec-account" class="efp-step"><span class="num">4</span>Account details</a>
                    <a href="#sec-contact" class="efp-step"><span class="num">5</span>Contact & status</a>
                </div>
            </div>
        </aside>

        <form method="POST" id="frm_create" action="{{ route('admin.employees.store') }}" class="efp-body">
            @csrf
            @if(!empty($candidate))
                <input type="hidden" name="candidate_id" value="{{ $candidate->id }}">
                <div class="efp-note"><i class="ti ti-user-check"></i>Creating the employee for hired candidate <b>{{ $candidate->name }}</b>. A work email is required. After saving, the candidate moves to History in Recruitment.</div>
            @endif

            <div class="efp-note"><i class="ti ti-info-circle"></i>Choose a designation to generate the employee code and load the matching reporting managers.</div>

            <!-- Section 1: Identification -->
            <div class="efp-section" id="sec-identification"><i class="ti ti-user-circle"></i>Identification</div>
            <div class="efp-grid">
                <div class="efp-field full">
                    <label for="c_employee_name"><i class="ti ti-user"></i>Employee Name *</label>
                    <input type="text" id="c_employee_name" name="c_employee_name" value="{{ old('c_employee_name', $prefill['name'] ?? '') }}"
                        data-message="Please enter Employee Name" class="form-control mandatory"
                        placeholder="Enter full name">
                    @error('c_employee_name')
                    <div class="text-danger efp-err">{{ $message }}</div>
                    @enderror
                </div>
                <div class="efp-field full">
                    <label for="c_employee_address"><i class="ti ti-map-pin"></i>Address *</label>
                    <textarea id="c_employee_address" name="c_employee_address"
                        data-message="Please enter Employee Address" class="form-control mandatory"
                        placeholder="Enter Address">{{ old('c_employee_address') }}</textarea>
                    @error('c_employee_address')
                    <div class="text-danger efp-err">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Section 2: Personal & HR Details (mirrors the HR module's own employee fields) -->
            <div class="efp-section" id="sec-personal"><i class="ti ti-id-badge-2"></i>Personal & HR Details</div>
            <div class="efp-grid">
                <div class="efp-field">
                    <label for="date_of_birth"><i class="ti ti-cake"></i>Date of Birth</label>
                    <input type="date" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth') }}"
                        class="form-control">
                    @error('date_of_birth')
                    <div class="text-danger efp-err">{{ $message }}</div>
                    @enderror
                </div>
                <div class="efp-field">
                    <label for="gender"><i class="ti ti-gender-bigender"></i>Gender</label>
                    <select id="gender" name="gender" class="form-select">
                        <option value="">Select</option>
                        <option value="male" {{ old('gender') === 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ old('gender') === 'female' ? 'selected' : '' }}>Female</option>
                        <option value="other" {{ old('gender') === 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('gender')
                    <div class="text-danger efp-err">{{ $message }}</div>
                    @enderror
                </div>
                <div class="efp-field">
                    <label for="personal_email"><i class="ti ti-mail-opened"></i>Personal Email</label>
                    <input type="email" id="personal_email" name="personal_email" value="{{ old('personal_email', $prefill['email'] ?? '') }}"
                        class="form-control" placeholder="personal@email.com">
                    @error('personal_email')
                    <div class="text-danger efp-err">{{ $message }}</div>
                    @enderror
                </div>
                <div class="efp-field">
                    <label for="n_employee_phone"><i class="ti ti-phone"></i>Mobile Number</label>
                    <input type="text" id="n_employee_phone" name="n_employee_phone" value="{{ old('n_employee_phone', $prefill['phone'] ?? '') }}"
                        class="form-control" maxlength="10" inputmode="numeric" placeholder="10-digit mobile number">
                    @error('n_employee_phone')
                    <div class="text-danger efp-err">{{ $message }}</div>
                    @enderror
                </div>
                <div class="efp-field">
                    <label for="city"><i class="ti ti-building"></i>City</label>
                    <input type="text" id="city" name="city" value="{{ old('city') }}" class="form-control"
                        placeholder="Kochi">
                    @error('city')
                    <div class="text-danger efp-err">{{ $message }}</div>
                    @enderror
                </div>
                <div class="efp-field">
                    <label for="department_id"><i class="ti ti-sitemap"></i>Department</label>
                    <select id="department_id" name="department_id" class="form-select">
                        <option value="">Select Department</option>
                        @foreach($hrDepartments as $dept)
                        <option value="{{ $dept->id }}" {{ old('department_id', $prefill['department_id'] ?? '') == $dept->id ? 'selected' : '' }}>
                            {{ $dept->name }}
                        </option>
                        @endforeach
                    </select>
                    <small class="efp-hint">Used by the HR module.</small>
                    @error('department_id')
                    <div class="text-danger efp-err">{{ $message }}</div>
                    @enderror
                </div>
                <div class="efp-field">
                    <label for="date_of_joining"><i class="ti ti-calendar-plus"></i>Date of Joining</label>
                    <input type="date" id="date_of_joining" name="date_of_joining"
                        value="{{ old('date_of_joining', now()->toDateString()) }}" class="form-control">
                    @error('date_of_joining')
                    <div class="text-danger efp-err">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Section 3: Role & Assignment -->
            <div class="efp-section" id="sec-role"><i class="ti ti-briefcase"></i>Role & Assignment</div>
            <div class="efp-grid">
                <div class="efp-field">
                    <label for="n_designation_id"><i class="ti ti-briefcase"></i>Designation *</label>
                    <select id="n_designation_id" name="n_designation_id" data-message="Please select a Designation"
                        class="form-select mandatory">
                        <option value="">Select Designation</option>
                        @foreach($designations as $designation)
                        @php
                        $desigName = strtoupper(trim($designation->c_designation));
                        $storeRequired = in_array($desigName, ['CSA', 'C&A', 'SM']) ? 1 : 0;
                        @endphp
                        <option value="{{ $designation->n_designation_id }}"
                            data-identifier="{{ $designation->identifier }}" data-store="{{ $storeRequired }}"
                            {{ old('n_designation_id', $prefill['n_designation_id'] ?? '') == $designation->n_designation_id ? 'selected' : '' }}>
                            {{ $designation->c_designation }}
                        </option>
                        @endforeach
                    </select>
                    @if(!empty($prefill['designation_note']))
                    <div class="efp-err" style="color:#A16207;">{{ $prefill['designation_note'] }}</div>
                    @endif
                    @error('n_designation_id')
                    <div class="text-danger efp-err">{{ $message }}</div>
                    @enderror
                </div>
                <div class="efp-field">
                    <label for="c_employee_code"><i class="ti ti-id-badge-2"></i>Employee Code *</label>
                    <input type="text" id="c_employee_code" name="c_employee_code" value="{{ old('c_employee_code') }}"
                        class="form-control" placeholder="Select designation" readonly>
                    @error('c_employee_code')
                    <div class="text-danger efp-err">{{ $message }}</div>
                    @enderror
                </div>
                <div class="efp-field" id="team_lead_field" style="display:none;">
                    <label for="team_lead_id"><i class="ti ti-users-group"></i>Team Lead</label>
                    <select id="team_lead_id" class="form-select">
                        <option value="">Select Team Lead</option>
                    </select>
                    <small class="efp-hint">Pick the team lead first, then the reporting manager under them.</small>
                </div>
                <div class="efp-field full" id="reporting_to_field">
                    <label for="reporting_to"><i class="ti ti-user-check"></i>Reporting Manager</label>
                    <select name="reporting_to" id="reporting_to" class="form-select">
                        <option value="">Select Reporting Manager</option>
                        @if(isset($employees))
                        @foreach ($employees as $employee)
                        <option value="{{ $employee->n_employee_id }}">
                            {{ $employee->c_employee_name }}
                        </option>
                        @endforeach
                        @endif
                    </select>
                    <small class="efp-hint" id="rm-hint"></small>
                    @error('reporting_to')
                    <div class="text-danger efp-err">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Section 4: Account Details -->
            <div class="efp-section" id="sec-account"><i class="ti ti-building-bank"></i>Account Details</div>
            <div class="efp-grid">
                <div class="efp-field">
                    <label for="account_number"><i class="ti ti-hash"></i>Account Number</label>
                    <input type="text" id="account_number" name="account_number" value="{{ old('account_number') }}"
                        data-message="Please add Account Number" class="form-control" placeholder="ACC-001">
                    @error('account_number')
                    <div class="text-danger efp-err">{{ $message }}</div>
                    @enderror
                </div>
                <div class="efp-field">
                    <label for="ifsc_code"><i class="ti ti-barcode"></i>IFSC Code</label>
                    <input type="text" id="ifsc_code" name="ifsc_code" value="{{ old('ifsc_code') }}"
                        data-message="Please enter IFSC Code" class="form-control" placeholder="Enter IFSC code">
                    @error('ifsc_code')
                    <div class="text-danger efp-err">{{ $message }}</div>
                    @enderror
                </div>
                <div class="efp-field">
                    <label for="bank_name"><i class="ti ti-building-bank"></i>Bank Name</label>
                    <input type="text" id="bank_name" name="bank_name" value="{{ old('bank_name') }}"
                        data-message="Please add Bank name" class="form-control" placeholder="SBI">
                    @error('bank_name')
                    <div class="text-danger efp-err">{{ $message }}</div>
                    @enderror
                </div>
                <div class="efp-field">
                    <label for="branch_name"><i class="ti ti-map-2"></i>Branch Name</label>
                    <input type="text" id="branch_name" name="branch_name" value="{{ old('branch_name') }}"
                        data-message="Please add Branch name" class="form-control" placeholder="KOCHI">
                    @error('branch_name')
                    <div class="text-danger efp-err">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Section 5: Contact & Status -->
            <div class="efp-section" id="sec-contact"><i class="ti ti-mail"></i>Contact & Status</div>
            <div class="efp-grid">
                <div class="efp-field">
                    <label for="c_employee_email"><i class="ti ti-mail"></i>Email Address *</label>
                    <input type="email" id="c_employee_email" name="c_employee_email"
                        value="{{ old('c_employee_email') }}" data-message="Please enter an Email Address"
                        class="form-control mandatory" placeholder="example@company.com">
                    @error('c_employee_email')
                    <div class="text-danger efp-err">{{ $message }}</div>
                    @enderror
                </div>
                <div class="efp-field">
                    <label for="c_status"><i class="ti ti-circle-half-2"></i>Employment Status *</label>
                    <select id="c_status" name="c_status" class="form-select mandatory"
                        data-message="Please select Status">
                        <option value="">Select Status</option>
                        <option value="Y" {{ old('c_status') === 'Y' ? 'selected' : '' }}>Active</option>
                        <option value="N" {{ old('c_status') === 'N' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('c_status')
                    <div class="text-danger efp-err">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="efp-foot">
                <span class="efp-hint-secure"><i class="ti ti-asterisk"></i>Fields marked * are required</span>
                <a href="{{ route('admin.employees.index') }}" class="efp-btn efp-btn-secondary">Cancel</a>
                <button type="submit" id="btn_create" class="efp-btn efp-btn-primary">
                    <i class="ti ti-plus"></i>Create Employee
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script src="{{asset('dist/js/custom.js?1')}}"></script>
<script>
$(document).ready(function() {

    // Designations picked in two steps (Team Lead, then manager) - keep in sync
    // with EmployeeController::MANAGER_VIA_TEAM_LEAD.
    const TEAM_LEAD_FLOW = ['FCA'];
    const managersUrl = id => "{{ url('/admin/employees/reporting-managers') }}/" + id;
    const emptyManager = '<option value="">Select Reporting Manager</option>';

    function label(emp) {
        return `${emp.c_employee_name}${emp.c_designation ? ' — ' + emp.c_designation : ''}`;
    }

    function isTeamLeadFlow() {
        return TEAM_LEAD_FLOW.includes($('#n_designation_id option:selected').data('identifier'));
    }

    // Step 2 (FCA): managers under the chosen team lead
    function loadUnderTeamLead(designation, leadId) {
        $('#rm-hint').text('');

        if (!leadId) {
            $('#reporting_to').html('<option value="">Select team lead first</option>');
            return;
        }

        $('#reporting_to').html('<option value="">Loading...</option>');

        $.getJSON(managersUrl(designation), { team_lead: leadId }, function(data) {
            let options = '';
            const onlyLead = data.length && data.every(e => e.is_lead);

            if (onlyLead) {
                // No FCO under this team lead: the team lead is the manager
                $.each(data, (i, emp) => options += `<option value="${emp.n_employee_id}" selected>${label(emp)}</option>`);
                $('#rm-hint').text('No FCOs under this team lead — reporting directly to the team lead.');
            } else {
                options = emptyManager;
                $.each(data, function(i, emp) {
                    options += `<option value="${emp.n_employee_id}">${label(emp)}</option>`;
                });
                if (!data.length) options = '<option value="">No reporting managers found</option>';
            }

            $('#reporting_to').html(options);
        }).fail(function(xhr) {
            console.error('Managers failed', xhr.status, xhr.responseText);
            $('#reporting_to').html('<option value="">Could not load managers (' + xhr.status + ')</option>');
        });
    }

    // Load managers for the selected designation
    function loadReportingManagers() {
        const designation = $('#n_designation_id').val();
        $('#rm-hint').text('');

        if (!designation) {
            $('#team_lead_field').hide();
            $('#reporting_to_field').addClass('full');
            $('#reporting_to').html(emptyManager);
            return;
        }

        if (isTeamLeadFlow()) {
            $('#team_lead_field').show();
            $('#reporting_to_field').removeClass('full');
            $('#reporting_to').html('<option value="">Select team lead first</option>');
            $('#team_lead_id').html('<option value="">Loading team leads...</option>');

            $.getJSON(managersUrl(designation), { list: 'team_leads' }, function(data) {
                let options = '<option value="">Select Team Lead</option>';
                $.each(data, function(i, emp) {
                    options += `<option value="${emp.n_employee_id}">${label(emp)}</option>`;
                });
                $('#team_lead_id').html(options);
            }).fail(function(xhr) {
                console.error('Team leads failed', xhr.status, xhr.responseText);
                $('#team_lead_id').html('<option value="">Could not load team leads</option>');
            });
            return;
        }

        // Everyone else: single manager list
        $('#team_lead_field').hide();
        $('#reporting_to_field').addClass('full');
        $('#reporting_to').html('<option value="">Loading managers...</option>');

        $.getJSON(managersUrl(designation), function(data) {
            let options = emptyManager;
            $.each(data, function(i, emp) {
                options += `<option value="${emp.n_employee_id}">${label(emp)}</option>`;
            });
            if (!data.length) options = '<option value="">No reporting managers found</option>';
            $('#reporting_to').html(options);
        }).fail(function(xhr) {
            console.error('Reporting managers failed', xhr.status, xhr.responseText);
            $('#reporting_to').html('<option value="">Could not load managers (' + xhr.status + ')</option>');
        });
    }

    $('#team_lead_id').on('change', function() {
        loadUnderTeamLead($('#n_designation_id').val(), $(this).val());
    });

    $('#n_designation_id').change(function() {

        let designation = $(this).val();

        // Clear employee code when designation is removed
        if (!designation) {
            $('#c_employee_code').val('');
            loadReportingManagers();
            return;
        }

        // Generate employee code
        $.ajax({
            url: "{{ url('/admin/employees/generate-code') }}/" + designation,
            type: 'GET',
            success: function(response) {
                $('#c_employee_code').val(response.employee_code);
            },
            error: function(xhr) {
                console.log(xhr.responseText);
                $('#c_employee_code').val('');
            }
        });

        // Reporting manager(s): FCA picks a team lead first, then the manager
        // under them; everyone else gets one list (see getReportingManagers()).
        loadReportingManagers();
    });

    // Designation list follows the selected department: only designations HR has
    // set up under that department are offered. No department, or a department with
    // no designations set up yet, shows the full list.
    const deptDesignations = @json($deptDesignations);
    const $desig = $('#n_designation_id');
    const allDesigOptions = $desig.find('option').clone();
    const normTitle = t => (t || '').toLowerCase().replace(/[^a-z0-9]+/g, '');

    function filterDesignations() {
        const dept = $('#department_id').val();
        const allowed = dept ? (deptDesignations[dept] || []) : [];
        const current = $desig.val();
        const restrict = allowed.length > 0;

        $desig.empty();
        allDesigOptions.each(function () {
            const $o = $(this).clone();
            if (!$o.val() || !restrict || allowed.includes(normTitle($o.text()))) {
                $desig.append($o);
            }
        });

        $('#dept-desig-note').remove();
        if (dept && !restrict) {
            $desig.after('<div id="dept-desig-note" class="efp-err" style="color:#A16207;">No designations are set up for this department yet, so all are shown.</div>');
        }

        if (current && $desig.find('option[value="' + current + '"]').length) {
            $desig.val(current);
        } else {
            $desig.val('');
            if (current) { $desig.trigger('change'); }   // clears employee code / managers
        }
    }

    $('#department_id').on('change', filterDesignations);
    filterDesignations();

    // Designation filled from the hired candidate's requisition: load the
    // employee code and reporting managers as if it had been picked by hand.
    @if(!empty($prefill['n_designation_id']) && !old('n_designation_id'))
    $('#n_designation_id').trigger('change');
    @endif

});
</script>
@endpush
@endsection