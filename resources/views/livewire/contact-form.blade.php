<div>
    @php
        use Illuminate\Support\Facades\Route;
    @endphp
    <div class="flex flex-col sm:flex-row sm:space-x-8">
        @if($sidebar)
            <x-contact-form-sidebar/>
        @endif

        <div x-data="{ is_sent: @entangle('is_sent').live }" @class(["overflow-hidden", "sm:w-2/3" => $sidebar]) wire:key="contact-form">
            {{--                        <p @click="is_sent = !is_sent">toggle</p>--}}
            <div class="w-[200%] min-h-full grid grid-cols-2 gap-x-4 pl-2 transition-all duration-500 ease-in-out"
                 :class="is_sent ? '-translate-x-1/2' : 'transalte-x-0'">


                <form wire:submit="save"
                      x-bind:inert="is_sent"
                      class="space-y-4 mt-24 sm:mt-0 grid grid-cols-1 md:grid-cols-2 gap-y-4 md:gap-x-4">
                    <flux:input wire:model="data.firstname" label="{{ __('contact.form.firstname') }}" autocomplete="given-name" required badge="{{ __('form.required') }}"/>
                    <flux:input wire:model="data.lastname" label="{{ __('contact.form.lastname') }}" autocomplete="family-name" required badge="{{ __('form.required') }}"/>
                    <flux:input wire:model="data.email" label="{{ __('form.email') }}" type="email" autocomplete="email" required badge="{{ __('form.required') }}"/>
                    <flux:input wire:model="data.phone" label="{{ __('contact.form.phone') }}" type="tel" autocomplete="tel" :required="$damageReport" :badge="$damageReport ? __('form.required') : null"/>

                    <div class="md:col-span-2 space-y-4">
                        @if($this->asksForAddress())
                            <flux:input wire:model="data.address" :description="$damageReport ? __('contact.form.address_description') : __('contact.form.address_optional_description')" label="{{ __('contact.form.property_address') }}" :required="$damageReport" :badge="$damageReport ? __('form.required') : null"/>
                        @endif
                        <flux:input wire:model="data.subject" label="{{ __('contact.form.subject') }}" :required="$damageReport" :badge="$damageReport ? __('form.required') : null"/>
                        <flux:textarea wire:model="data.message" label="{{ __('contact.form.message') }}" rows="6" required badge="{{ __('form.required') }}"/>
                    </div>


                    <div class="col-span-full" wire:key="contact-form-upload-container">
                        <flux:label>{{ __('contact.form.upload_label') }}</flux:label>
                        <livewire:dropzone
                                wire:key="dropzone"
                                wire:model="uploads"
                                :rules="['mimes:png,jpg,jpeg,pdf','max:5120']"
                                :multiple="true"/>
                        <flux:error name="uploads"/>
                    </div>

                    <div class="md:col-span-2 space-y-4">
                        <flux:checkbox wire:model="data.terms"
                                       label="{{ __('contact.form.terms_label') }}"/>
                    </div>


                    @if($turnstileSiteKey)
                        {{-- Cloudflare's script is loaded only when the visitor starts to fill in the form. The box shows up only if the visitor has to do something. --}}
                        <div wire:ignore wire:key="turnstile" class="md:col-span-2" x-data="turnstile(@js($turnstileSiteKey))" x-on:turnstile-reset.window="reset()">
                            <div x-ref="widget"></div>
                        </div>
                    @endif

                    @error('save')
                        <p class="mb-4 text-red-600" role="alert">{{ $message }}</p>
                    @enderror

                    <div x-data="{ isLoading: false }"
                         x-on:upload.window="isLoading = $event.detail"
                         wire:ignore
                    >
                        <div :class="isLoading ? 'opacity-0' : 'opacity-100'" class="transition-all duration-500 ease-in-out delay-[1s]">
                            <x-button>{{ __('contact.form.submit') }}</x-button>
                        </div>
                    </div>

                </form>

                <x-contact-form-sent/>
            </div>
        </div>
    </div>
</div>

@script
<script>
    Alpine.data('turnstile', (siteKey) => {
        let widget = null
        let requested = false

        return {
            init() {
                this.$root.closest('form').addEventListener('focusin', () => this.show())
            },

            async show() {
                if (requested) return
                requested = true

                try {
                    await this.loadScript()
                } catch (error) {
                    // Tried again at the next field; without a token the server explains what to do.
                    requested = false
                    return
                }

                if (! this.$refs.widget?.isConnected) return

                const setToken = (token) => this.$wire.set('turnstileToken', token, false)
                widget = window.turnstile.render(this.$refs.widget, {
                    sitekey: siteKey,
                    appearance: 'interaction-only',
                    language: document.documentElement.lang || 'auto',
                    theme: document.documentElement.classList.contains('dark') ? 'dark' : 'light',
                    'response-field': false,
                    callback: setToken,
                    'expired-callback': () => setToken(''),
                })
            },

            loadScript() {
                return window.turnstileScript ??= new Promise((resolve, reject) => {
                    const script = document.createElement('script')
                    script.src = 'https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit'
                    script.onload = resolve
                    script.onerror = () => {
                        window.turnstileScript = null
                        script.remove()
                        reject(new Error('Turnstile could not be loaded'))
                    }
                    document.head.append(script)
                })
            },

            reset() {
                if (widget !== null) window.turnstile.reset(widget)
            },

            destroy() {
                if (widget !== null) window.turnstile.remove(widget)
            },
        }
    })
</script>
@endscript
