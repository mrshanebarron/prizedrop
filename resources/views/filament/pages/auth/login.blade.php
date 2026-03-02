<div class="min-h-screen flex items-center justify-center relative overflow-hidden" style="background: #0a0a1a;">
    {{-- CSS-only background --}}
    <div style="position: absolute; inset: 0; background: radial-gradient(ellipse at 30% 20%, rgba(99, 102, 241, 0.15) 0%, transparent 50%), radial-gradient(ellipse at 70% 80%, rgba(139, 92, 246, 0.1) 0%, transparent 50%), radial-gradient(ellipse at 50% 50%, rgba(99, 102, 241, 0.05) 0%, transparent 70%);"></div>

    {{-- Grid lines --}}
    <div style="position: absolute; inset: 0; opacity: 0.03; background-image: linear-gradient(rgba(255,255,255,0.1) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.1) 1px, transparent 1px); background-size: 60px 60px;"></div>

    <div class="relative w-full max-w-md mx-4">
        {{-- Logo --}}
        <div class="text-center mb-8">
            <div class="inline-flex items-center gap-3 mb-4">
                <div style="width: 40px; height: 40px; background: #6366f1; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                    <svg style="width: 22px; height: 22px; color: white;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7" />
                    </svg>
                </div>
                <span style="font-family: Georgia, 'Times New Roman', serif; font-size: 1.5rem; font-weight: bold; color: white;">PrizeDrop</span>
            </div>
            <p style="color: #64748b; font-size: 0.875rem;">Admin Panel</p>
        </div>

        {{-- Glass card --}}
        <div style="background: rgba(17, 17, 39, 0.8); backdrop-filter: blur(20px); border: 1px solid rgba(99, 102, 241, 0.2); border-radius: 1rem; padding: 2rem; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);">
            {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::AUTH_LOGIN_FORM_BEFORE, scopes: $this->getRenderHookScopes()) }}

            <x-filament-panels::form id="form" wire:submit="authenticate">
                {{ $this->form }}

                <x-filament-panels::form.actions
                    :actions="$this->getCachedFormActions()"
                    :full-width="$this->hasFullWidthFormActions()"
                />
            </x-filament-panels::form>

            {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::AUTH_LOGIN_FORM_AFTER, scopes: $this->getRenderHookScopes()) }}

            {{-- Pre-filled credentials hint --}}
            <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid rgba(99, 102, 241, 0.15); text-align: center;">
                <p style="color: #64748b; font-size: 0.75rem; margin-bottom: 0.5rem;">Demo Credentials</p>
                <p style="color: #94a3b8; font-size: 0.8125rem; font-family: ui-monospace, monospace;">admin@prizedrop.test</p>
                <p style="color: #94a3b8; font-size: 0.8125rem; font-family: ui-monospace, monospace;">PrizeDrop!Demo2026</p>
            </div>
        </div>

        {{-- Footer --}}
        <p style="text-align: center; color: #475569; font-size: 0.75rem; margin-top: 2rem;">&copy; {{ date('Y') }} PrizeDrop Ltd. All rights reserved.</p>
    </div>
</div>
