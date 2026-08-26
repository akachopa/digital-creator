<div class="min-h-screen flex items-center justify-center p-6">
    <div class="w-full max-w-md card p-8">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center font-bold" style="background:#14b8a6;color:#042f2e;">OS</div>
            <div>
                <div class="font-semibold text-lg">AI Company OS</div>
                <div class="text-sm" style="color:var(--muted)">Autonomous Digital Product Factory</div>
            </div>
        </div>
        <form wire:submit="login" class="space-y-4">
            <div>
                <label class="text-xs font-semibold">Email</label>
                <input class="input mt-1" type="email" wire:model="email">
                @error('email') <p class="text-xs mt-1" style="color:var(--danger)">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="text-xs font-semibold">Password</label>
                <input class="input mt-1" type="password" wire:model="password">
            </div>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" wire:model="remember"> Ingat saya</label>
            <button class="btn btn-primary w-full justify-center">Masuk</button>
        </form>
        <div class="mt-6 text-xs p-3 rounded-lg" style="background:var(--surface-2);color:var(--muted)">
            Demo: <code>robbi@aicompany.test</code> / <code>password</code><br>
            admin@, operator@, viewer@ aicompany.test
        </div>
    </div>
</div>
