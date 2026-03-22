<x-app-layout>
    <div class="p-6 max-w-5xl mx-auto min-h-screen">
        <div class="flex items-center justify-between mb-6 border-b pb-4 dark:border-gray-800">
            <div>
                <h1 class="text-2xl font-black text-gray-900 dark:text-gray-100 uppercase italic">
                    Customize <span class="text-indigo-600">Appearance</span>
                </h1>
                <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">Adjust how your exam looks for participants.</p>
            </div>
            <a href="{{ route('surveys.show', $survey) }}" class="text-sm font-bold text-gray-500 hover:text-gray-700 dark:hover:text-gray-300 uppercase tracking-widest transition-colors">Back to Survey</a>
        </div>

        @if (session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl flex items-center gap-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        @endif

        <form action="{{ route('surveys.appearance.update', $survey) }}" method="POST" enctype="multipart/form-data" class="space-y-8 pb-20">
            @csrf
            @method('PUT')

            <!-- SECTION 1: CORE THEME -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                <div class="p-4 bg-gray-50 dark:bg-gray-900/50 border-b dark:border-gray-700">
                    <h2 class="text-xs font-black uppercase tracking-[0.2em] text-gray-400">Core Theme & Visibility</h2>
                </div>
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-sm font-black text-gray-900 dark:text-gray-100 uppercase tracking-widest mb-2">Primary Color</label>
                        <div class="flex items-center gap-4">
                            <input type="color" name="settings[primary_color]" value="{{ $survey->settings['primary_color'] ?? '#4f46e5' }}" 
                                   class="h-12 w-20 p-1 rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 cursor-pointer shadow-sm">
                            <input type="text" value="{{ $survey->settings['primary_color'] ?? '#4f46e5' }}" readonly
                                   class="text-sm font-mono border-none bg-gray-100 dark:bg-gray-700 dark:text-gray-300 rounded-lg px-3 py-2">
                        </div>
                    </div>
                    <div class="flex flex-col gap-4">
                        <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-900/30 rounded-xl">
                            <span class="text-sm font-bold text-gray-700 dark:text-gray-300">Show Score at End</span>
                            <input type="hidden" name="settings[show_score_at_end]" value="0">
                            <input type="checkbox" name="settings[show_score_at_end]" value="1" {{ ($survey->settings['show_score_at_end'] ?? true) ? 'checked' : '' }} class="rounded text-indigo-600 focus:ring-indigo-500">
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECTION 2: LOGO CUSTOMIZATION -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                <div class="p-4 bg-gray-50 dark:bg-gray-900/50 border-b dark:border-gray-700 flex items-center justify-between">
                    <h2 class="text-xs font-black uppercase tracking-[0.2em] text-gray-400">Brand Logo</h2>
                    <div class="flex items-center gap-2">
                        <span class="text-[10px] font-bold text-gray-400 uppercase">Visible</span>
                        <input type="hidden" name="settings[show_logo]" value="0">
                        <input type="checkbox" name="settings[show_logo]" value="1" {{ ($survey->settings['show_logo'] ?? true) ? 'checked' : '' }} class="rounded text-indigo-600 focus:ring-indigo-500">
                    </div>
                </div>
                <div class="p-6 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label class="block text-sm font-black text-gray-900 dark:text-gray-100 uppercase tracking-widest mb-4">Logo Source</label>
                            <div class="flex gap-4 mb-4">
                                <label class="flex items-center cursor-pointer">
                                    <input type="radio" name="settings[logo_source]" value="url" {{ ($survey->settings['logo_source'] ?? 'url') == 'url' ? 'checked' : '' }} class="hidden peer">
                                    <div class="px-4 py-2 bg-gray-100 dark:bg-gray-700 peer-checked:bg-indigo-600 peer-checked:text-white rounded-lg text-xs font-bold transition-all uppercase tracking-widest">URL Link</div>
                                </label>
                                <label class="flex items-center cursor-pointer">
                                    <input type="radio" name="settings[logo_source]" value="upload" {{ ($survey->settings['logo_source'] ?? 'url') == 'upload' ? 'checked' : '' }} class="hidden peer">
                                    <div class="px-4 py-2 bg-gray-100 dark:bg-gray-700 peer-checked:bg-indigo-600 peer-checked:text-white rounded-lg text-xs font-bold transition-all uppercase tracking-widest">Upload Image</div>
                                </label>
                            </div>
                            
                            <div x-data="{ source: '{{ $survey->settings['logo_source'] ?? 'url' }}' }">
                                <template x-if="source === 'url'">
                                    <input type="url" name="settings[logo_url]" value="{{ $survey->settings['logo_url'] ?? '' }}" 
                                           class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 rounded-xl shadow-sm" placeholder="https://example.com/logo.png">
                                </template>
                                <template x-if="source === 'upload'">
                                    <div class="space-y-2">
                                        <input type="file" name="settings[logo_upload]" class="w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-black file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                                        @if(isset($survey->settings['logo_path']))
                                            <p class="text-[10px] text-gray-400">Current: {{ $survey->settings['logo_path'] }}</p>
                                        @endif
                                    </div>
                                </template>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-black text-gray-900 dark:text-gray-100 uppercase tracking-widest mb-2">Logo Size (px)</label>
                                <input type="number" name="settings[logo_size]" value="{{ $survey->settings['logo_size'] ?? '80' }}" 
                                       class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 rounded-xl shadow-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-black text-gray-900 dark:text-gray-100 uppercase tracking-widest mb-2">Alignment</label>
                                <select name="settings[logo_align]" class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 rounded-xl shadow-sm uppercase text-xs font-bold">
                                    <option value="left" {{ ($survey->settings['logo_align'] ?? 'center') == 'left' ? 'selected' : '' }}>Left</option>
                                    <option value="center" {{ ($survey->settings['logo_align'] ?? 'center') == 'center' ? 'selected' : '' }}>Center</option>
                                    <option value="right" {{ ($survey->settings['logo_align'] ?? 'center') == 'right' ? 'selected' : '' }}>Right</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECTION 3: INTRO / WELCOME SCREEN -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                <div class="p-4 bg-gray-50 dark:bg-gray-900/50 border-b dark:border-gray-700 flex items-center justify-between">
                    <h2 class="text-xs font-black uppercase tracking-[0.2em] text-gray-400">Intro Screen</h2>
                    <div class="flex items-center gap-2">
                        <span class="text-[10px] font-bold text-gray-400 uppercase">Visible</span>
                        <input type="hidden" name="settings[show_intro]" value="0">
                        <input type="checkbox" name="settings[show_intro]" value="1" {{ ($survey->settings['show_intro'] ?? true) ? 'checked' : '' }} class="rounded text-indigo-600 focus:ring-indigo-500">
                    </div>
                </div>
                <div class="p-6 space-y-6">
                    <div>
                        <label class="block text-sm font-black text-gray-900 dark:text-gray-100 uppercase tracking-widest mb-2">Message Content</label>
                        <textarea name="settings[welcome_message]" rows="4" 
                                  class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 rounded-xl shadow-sm"
                                  placeholder="Type your welcome message here...">{{ $survey->settings['welcome_message'] ?? '' }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-black text-gray-900 dark:text-gray-100 uppercase tracking-widest mb-2">Font Family</label>
                            <select name="settings[intro_font]" class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 rounded-xl shadow-sm text-sm">
                                <option value="sans-serif" {{ ($survey->settings['intro_font'] ?? '') == 'sans-serif' ? 'selected' : '' }}>Default Sans</option>
                                <option value="Roboto" {{ ($survey->settings['intro_font'] ?? '') == 'Roboto' ? 'selected' : '' }}>Roboto</option>
                                <option value="Playfair Display" {{ ($survey->settings['intro_font'] ?? '') == 'Playfair Display' ? 'selected' : '' }}>Playfair Display (Serif)</option>
                                <option value="Montserrat" {{ ($survey->settings['intro_font'] ?? '') == 'Montserrat' ? 'selected' : '' }}>Montserrat</option>
                                <option value="Open Sans" {{ ($survey->settings['intro_font'] ?? '') == 'Open Sans' ? 'selected' : '' }}>Open Sans</option>
                                <option value="Lora" {{ ($survey->settings['intro_font'] ?? '') == 'Lora' ? 'selected' : '' }}>Lora</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-black text-gray-900 dark:text-gray-100 uppercase tracking-widest mb-2">Text Size</label>
                            <select name="settings[intro_size]" class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 rounded-xl shadow-sm text-sm">
                                <option value="text-sm" {{ ($survey->settings['intro_size'] ?? 'text-lg') == 'text-sm' ? 'selected' : '' }}>Small</option>
                                <option value="text-base" {{ ($survey->settings['intro_size'] ?? 'text-lg') == 'text-base' ? 'selected' : '' }}>Normal</option>
                                <option value="text-lg" {{ ($survey->settings['intro_size'] ?? 'text-lg') == 'text-lg' ? 'selected' : '' }}>Large</option>
                                <option value="text-xl" {{ ($survey->settings['intro_size'] ?? 'text-lg') == 'text-xl' ? 'selected' : '' }}>Extra Large</option>
                                <option value="text-2xl" {{ ($survey->settings['intro_size'] ?? 'text-lg') == 'text-2xl' ? 'selected' : '' }}>Title Size</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-black text-gray-900 dark:text-gray-100 uppercase tracking-widest mb-2">Text Color</label>
                            <input type="color" name="settings[intro_color]" value="{{ $survey->settings['intro_color'] ?? '#4b5563' }}" 
                                   class="h-10 w-full p-1 rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 cursor-pointer">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-black text-gray-900 dark:text-gray-100 uppercase tracking-widest mb-2">Alignment</label>
                            <div class="flex gap-2">
                                @foreach(['left', 'center', 'right', 'justify'] as $align)
                                    <label class="flex-1 cursor-pointer">
                                        <input type="radio" name="settings[intro_align]" value="{{ $align }}" {{ ($survey->settings['intro_align'] ?? 'left') == $align ? 'checked' : '' }} class="hidden peer">
                                        <div class="py-2 text-center bg-gray-100 dark:bg-gray-700 peer-checked:bg-indigo-600 peer-checked:text-white rounded-lg text-[10px] font-bold uppercase transition-all">
                                            {{ $align }}
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-black text-gray-900 dark:text-gray-100 uppercase tracking-widest mb-2">Text Case</label>
                            <select name="settings[intro_transform]" class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 rounded-xl shadow-sm text-sm uppercase font-bold">
                                <option value="none" {{ ($survey->settings['intro_transform'] ?? 'none') == 'none' ? 'selected' : '' }}>Normal (As typed)</option>
                                <option value="uppercase" {{ ($survey->settings['intro_transform'] ?? 'none') == 'uppercase' ? 'selected' : '' }}>UPPERCASE</option>
                                <option value="lowercase" {{ ($survey->settings['intro_transform'] ?? 'none') == 'lowercase' ? 'selected' : '' }}>lowercase</option>
                                <option value="capitalize" {{ ($survey->settings['intro_transform'] ?? 'none') == 'capitalize' ? 'selected' : '' }}>Capitalize Each Word</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FOOTER ACTIONS -->
            <div class="mt-12 pt-8 border-t dark:border-gray-700 flex flex-col md:flex-row items-center justify-end gap-4">
                <a href="{{ route('surveys.show', $survey) }}" 
                   class="w-full md:w-auto text-center px-8 py-3 rounded-xl text-sm font-bold text-gray-500 uppercase tracking-widest hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                    Discard Changes
                </a>
                <button type="submit" 
                        class="w-full md:w-auto bg-indigo-600 hover:bg-indigo-700 text-white font-black px-12 py-3 rounded-xl shadow-lg shadow-indigo-500/30 transition-all active:scale-95 uppercase tracking-widest">
                    Apply All Settings
                </button>
            </div>
        </form>
    </div>

    <script>
        document.querySelectorAll('input[name="settings[logo_source]"]').forEach(radio => {
            radio.addEventListener('change', function() {
                const urlInput = document.querySelector('div[x-data]').__x.$data;
                urlInput.source = this.value;
            });
        });
    </script>
</x-app-layout>
