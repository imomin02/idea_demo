@props(['title', 'description'])
<section
    class="relative overflow-hidden rounded-[2rem] border border-white/10 bg-white/[0.03] px-6 py-10 shadow-[0_0_60px_rgba(34,211,238,0.08)] sm:px-10 lg:px-12">
    <div
        class="absolute inset-0 -z-10 bg-[radial-gradient(circle_at_top_left,_rgba(34,211,238,0.18),_transparent_32%),radial-gradient(circle_at_bottom_right,_rgba(59,130,246,0.14),_transparent_28%)]">
    </div>

    <div class="mx-auto max-w-xl">
        <div
            class="rounded-[1.75rem] border border-white/10 bg-black/40 p-6 shadow-2xl shadow-cyan-950/20 backdrop-blur-xl sm:p-8">
            <div class="mb-6">
                {{-- <p class="text-xs font-semibold uppercase tracking-[0.35em] text-cyan-300">{{ $title }}</p> --}}
                <h2 class="text-2xl font-semibold text-white">{{ $title }}</h2>
                <p class="mt-2 text-sm text-zinc-400">
                    {{ $description }}
                </p>
            </div>

            {{ $slot }}

        </div>
    </div>
</section>
