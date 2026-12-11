<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Otorisasi tetap di controller lewat authorizePermission(),
        // jadi di sini cukup true.
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'event_category_id' => 'required|exists:event_categories,id',
            'event_type' => 'required|in:free,paid',
            'audience_type' => 'required|in:public,gender,age',
            'registration_open' => 'nullable|date',
            'registration_close' => 'nullable|date|after_or_equal:registration_open',
            'start_at' => 'required|date',
            'end_at' => 'required|date|after:start_at',
            'location' => 'nullable|string|max:255',
            'price' => ['required_if:event_type,paid', 'nullable', 'numeric', 'min:0'],
            'transfer_bank_name' => ['required_if:event_type,paid', 'nullable', 'string', 'max:100'],
            'transfer_account_number' => [
                'required_if:event_type,paid', 'nullable', 'string', 'max:50',
                'regex:/^[0-9][0-9\s\-]*$/',
            ],
            'transfer_account_holder' => ['required_if:event_type,paid', 'nullable', 'string', 'max:150'],
            'cash_account_id' => ['required', 'uuid', 'exists:accounting_accounts,id'],
            'income_account_id' => ['required', 'uuid', 'exists:accounting_accounts,id'],
            'quota' => 'nullable|integer|min:1',
            'description' => 'nullable|string',
            'is_published' => 'required|boolean',
            'poster' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'youtube_links' => 'nullable|array',
            'youtube_links.*.url' => 'required|url|max:500',
            'youtube_links.*.title' => 'nullable|string|max:255',
            'gallery_images' => 'nullable|array',
            'gallery_images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'speaker_ids' => 'nullable|array',
            'speaker_ids.*' => 'exists:users,id',
            'google_maps_url' => 'nullable|url|max:2048',
            'rundowns' => 'nullable|array',
            'rundowns.*.rundown_date' => 'required|date',
            'rundowns.*.start_time' => 'required|date_format:H:i',
            'rundowns.*.end_time' => 'required|date_format:H:i',
            'rundowns.*.activity' => 'required|string|max:255',
            'rundowns.*.speaker' => 'nullable|string|max:255',
            'rundowns.*.location' => 'nullable|string|max:255',
            'faqs' => 'nullable|array',
            'faqs.*.question' => 'required|string|max:255',
            'faqs.*.answer' => 'required|string',
            'sponsorship_whatsapp' => 'nullable|string|max:30',
            'sponsorship_qris' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'has_certificate' => 'nullable|boolean',
            'certificate_template' => ['required_if:has_certificate,1', 'nullable', 'image', 'mimes:jpg,jpeg,png', 'max:4096'],
            'certificate_back' => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
            'name_top' => 'nullable|integer|between:0,100',
            'name_size' => 'nullable|integer|between:12,100',
            'name_color' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'name_left' => 'nullable|integer|between:0,100',
            'name_width' => 'nullable|integer|between:10,100',
        ];
    }
}