<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SignupSetting;
use Illuminate\Http\Request;

class AdminSignupSettingController extends Controller
{
    public function index()
    {
        $settings = SignupSetting::all_settings();
        $countries = SignupSetting::COUNTRY_CODES;
        $allowedCodes = SignupSetting::allowedCountryCodes();
        return view('admin.signup-settings.index', compact('settings', 'countries', 'allowedCodes'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'eligibility_question'       => 'required|string|max:500',
            'eligibility_yes_label'      => 'required|string|max:50',
            'eligibility_no_label'       => 'required|string|max:50',
            'eligibility_reject_message' => 'required|string|max:500',
            'onboarding_questions_count' => 'required|integer|min:1|max:10',
            'onboarding_passing_score'   => 'required|integer|min:1|max:10',
            'onboarding_max_attempts'    => 'required|integer|min:1|max:5',
            'onboarding_fail_message'    => 'required|string|max:500',
            'allowed_countries'          => 'required|array|min:1',
            'allowed_countries.*'        => 'in:CG,ZA',
        ]);

        SignupSetting::setMany([
            'eligibility_enabled'        => $request->boolean('eligibility_enabled') ? '1' : '0',
            'eligibility_question'       => $request->input('eligibility_question'),
            'eligibility_yes_label'      => $request->input('eligibility_yes_label'),
            'eligibility_no_label'       => $request->input('eligibility_no_label'),
            'eligibility_reject_message' => $request->input('eligibility_reject_message'),

            'onboarding_enabled'         => $request->boolean('onboarding_enabled') ? '1' : '0',
            'onboarding_questions_count' => $request->input('onboarding_questions_count'),
            'onboarding_passing_score'   => $request->input('onboarding_passing_score'),
            'onboarding_max_attempts'    => $request->input('onboarding_max_attempts'),
            'onboarding_fail_message'    => $request->input('onboarding_fail_message'),

            'phone_required'             => $request->boolean('phone_required') ? '1' : '0',
            'whatsapp_required'          => $request->boolean('whatsapp_required') ? '1' : '0',
            'allowed_countries'          => implode(',', $request->input('allowed_countries', [])),
        ]);

        return back()->with('success', 'Signup settings updated successfully.');
    }
}
