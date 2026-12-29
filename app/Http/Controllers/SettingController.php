<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Services\HistoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function __construct(
        private readonly HistoryService $historyService
    ) {}

    //Mostra o formulário de configurações
    public function edit(Request $request): View
    {
        abort_unless($request->user()->loadMissing('group')->isAdmin(), 403);

        $setting = Setting::current();
        $setting->load(['auditHistories.user']);

        return view('settings.form-settings', [
            'setting' => $setting,
            'histories' => $setting->auditHistories,
        ]);
    }

    //Atualiza as configurações do sistema
    public function update(Request $request): RedirectResponse
    {
        abort_unless($request->user()->loadMissing('group')->isAdmin(), 403);

        $request->validate([
            'is_production' => ['nullable', 'boolean'],
        ]);

        $setting = Setting::current();
        $setting->update([
            'is_production' => $request->boolean('is_production'),
        ]);

        $this->historyService->recordUpdated($setting);

        return redirect()
            ->route('settings.edit')
            ->with('success', 'Configurações atualizadas com sucesso.');
    }
}
