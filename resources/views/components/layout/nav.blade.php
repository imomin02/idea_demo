<nav class="sticky top-0 z-50 border-b border-white/10 bg-black/70 backdrop-blur-xl">
    <div class="mx-auto max-w-7xl px-4 py-4 sm:px-6 lg:px-8">
        <div
            class="flex flex-col gap-4 rounded-2xl border border-white/10 bg-white/5 px-4 py-4 shadow-[0_0_40px_rgba(255,255,255,0.04)] sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <a href="/" class="flex items-center gap-3">
                <div class="rounded-xl border border-white/10 bg-white/10 p-2">
                    <img src="/images/logo.png" alt="logo" class="h-9 w-auto sm:h-10">
                </div>

                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.35em] text-cyan-300">Ideas Demo</p>
                    <p class="text-xs text-zinc-400">Turn Your Ideas Into Reality</p>
                </div>
            </a>

            @auth
                <form method="POST" action="/logout">
                    @csrf
                    <button type="submit"
                        class="inline-flex items-center justify-center rounded-full bg-cyan-400 px-5 py-2.5 text-sm font-semibold text-slate-950 shadow-lg shadow-cyan-500/20 transition hover:bg-cyan-300">
                        Logout
                    </button>
                </form>
            @endauth

            @guest
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <a href="/login"
                        class="inline-flex items-center justify-center rounded-full border border-white/10 px-4 py-2 text-sm font-medium text-zinc-300 transition hover:border-cyan-400/40 hover:bg-white/5 hover:text-white">
                        Login
                    </a>
                    <a href="/register"
                        class="inline-flex items-center justify-center rounded-full border border-white/10 px-4 py-2 text-sm font-medium text-zinc-300 transition hover:border-cyan-400/40 hover:bg-white/5 hover:text-white">
                        Register
                    </a>
                </div>
            @endguest

        </div>
    </div>
</nav>
