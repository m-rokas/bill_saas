<div>
    <h1 class="page-title">Susisiekite</h1>
    <p class="page-subtitle">Turite klausimų? Parašykite mums!</p>

    <div class="content">
        @if($submitted)
            <div style="text-align: center; padding: 40px 20px;">
                <div
                    style="width: 80px; height: 80px; background: linear-gradient(135deg, #22c55e, #10b981); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                    <svg width="40" height="40" fill="none" stroke="white" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <h2 style="color: #22c55e; font-size: 24px; margin-bottom: 10px;">Ačiū!</h2>
                <p style="color: #94a3b8;">Jūsų žinutė išsiųsta. Atsakysime kuo greičiau.</p>
                <a href="{{ route('home') }}"
                    style="display: inline-block; margin-top: 20px; color: #a78bfa; text-decoration: none;">← Grįžti į
                    pradžią</a>
            </div>
        @else
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px;">
                <form wire:submit="submit" style="space-y: 20px;">
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; color: #94a3b8; font-size: 14px; margin-bottom: 8px;">Jūsų vardas
                            *</label>
                        <input type="text" wire:model="name" placeholder="Jonas Jonaitis"
                            style="width: 100%; padding: 14px 18px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; color: white; font-size: 15px;">
                        @error('name') <span style="color: #f87171; font-size: 13px;">{{ $message }}</span> @enderror
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; color: #94a3b8; font-size: 14px; margin-bottom: 8px;">El. paštas
                            *</label>
                        <input type="email" wire:model="email" placeholder="jonas@pavyzdys.lt"
                            style="width: 100%; padding: 14px 18px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; color: white; font-size: 15px;">
                        @error('email') <span style="color: #f87171; font-size: 13px;">{{ $message }}</span> @enderror
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; color: #94a3b8; font-size: 14px; margin-bottom: 8px;">Tema</label>
                        <input type="text" wire:model="subject" placeholder="Klausimas apie planą"
                            style="width: 100%; padding: 14px 18px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; color: white; font-size: 15px;">
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; color: #94a3b8; font-size: 14px; margin-bottom: 8px;">Žinutė *</label>
                        <textarea wire:model="message" rows="5" placeholder="Jūsų žinutė..."
                            style="width: 100%; padding: 14px 18px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; color: white; font-size: 15px; resize: vertical;"></textarea>
                        @error('message') <span style="color: #f87171; font-size: 13px;">{{ $message }}</span> @enderror
                    </div>

                    <button type="submit"
                        style="width: 100%; padding: 16px; background: linear-gradient(135deg, #8b5cf6, #d946ef); border: none; border-radius: 12px; color: white; font-size: 16px; font-weight: 600; cursor: pointer;">
                        <span wire:loading.remove>Siųsti žinutę</span>
                        <span wire:loading>Siunčiama...</span>
                    </button>
                </form>

                <div style="padding-left: 20px;">
                    <h3 style="color: white; font-size: 18px; margin-bottom: 20px;">Kiti būdai susisiekti</h3>

                    <div style="margin-bottom: 25px;">
                        <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                            <div
                                style="width: 40px; height: 40px; background: rgba(139, 92, 246, 0.2); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                <svg width="20" height="20" fill="none" stroke="#a78bfa" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <p style="color: #64748b; font-size: 13px; margin: 0;">El. paštas</p>
                                <p style="color: white; margin: 0;">info@billsaas.lt</p>
                            </div>
                        </div>

                        <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                            <div
                                style="width: 40px; height: 40px; background: rgba(139, 92, 246, 0.2); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                <svg width="20" height="20" fill="none" stroke="#a78bfa" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <p style="color: #64748b; font-size: 13px; margin: 0;">Atsakymo laikas</p>
                                <p style="color: white; margin: 0;">Per 24 valandas</p>
                            </div>
                        </div>
                    </div>

                    <div
                        style="background: rgba(139, 92, 246, 0.1); border: 1px solid rgba(139, 92, 246, 0.2); border-radius: 12px; padding: 20px;">
                        <h4 style="color: #a78bfa; font-size: 14px; margin: 0 0 10px;">💡 Pro patarimas</h4>
                        <p style="color: #94a3b8; font-size: 14px; margin: 0; line-height: 1.6;">Daugumą klausimų atsakome
                            per 2-4 valandas darbo metu (I-V, 9:00-18:00).</p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>