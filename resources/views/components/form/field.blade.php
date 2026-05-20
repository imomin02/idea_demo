 @props(['name', 'label', 'type' => 'text'])
 <div>
     <label for="{{ $name }}" class="mb-2 block text-sm font-medium text-zinc-200">{{ $label }}</label>
     <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name) }}"
         {{ $attributes }}
         class="block w-full rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-white placeholder:text-zinc-500 focus:border-cyan-400/50 focus:outline-none focus:ring-2 focus:ring-cyan-400/20">

     @error($name)
         <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
     @enderror
 </div>
