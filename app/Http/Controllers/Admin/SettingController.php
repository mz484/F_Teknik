<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SettingRequest;
use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class SettingController extends Controller
{
    public function edit(): View
    {
        $settings = [
            'sambutan' => Setting::getValue('sambutan', ''),
            'visi' => Setting::getValue('visi', ''),
            'misi' => Setting::getValue('misi', ''),
        ];

        return view('admin.settings.edit', compact('settings'));
    }

    public function update(SettingRequest $request): RedirectResponse
    {
        foreach ($request->validated() as $key => $value) {
            Setting::setValue($key, $value);
        }

        return back()->with('status', 'Profil fakultas berhasil diperbarui.');
    }
}
