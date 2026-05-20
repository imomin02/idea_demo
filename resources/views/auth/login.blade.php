<x-layout>
    <x-form title="Login" description="Welcome back">
        <form action="/login" method="POST" class="space-y-5">
            @csrf

            <x-form.field name="email" label="Email" type="email" />

            <x-form.field name="password" label="Password" type="password" />

            <button type="submit"
                class="inline-flex w-full items-center justify-center rounded-full bg-cyan-400 px-5 py-3 text-sm font-semibold text-slate-950 transition hover:bg-cyan-300 focus:outline-none focus:ring-2 focus:ring-cyan-300 focus:ring-offset-2 focus:ring-offset-black">
                Login
            </button>
        </form>
    </x-form>
</x-layout>
