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
                    <flux:input wire:model="data.phone" label="{{ __('contact.form.phone') }}" type="tel" autocomplete="tel" required badge="{{ __('form.required') }}"/>

                    <div class="md:col-span-2 space-y-4">
                        @if($address)
                            <flux:input wire:model="data.address" description="{{ __('contact.form.address_description') }}" label="{{ __('contact.form.property_address') }}" required badge="{{ __('form.required') }}"/>
                        @endif
                        <flux:input wire:model="data.subject" label="{{ __('contact.form.subject') }}" required badge="{{ __('form.required') }}"/>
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
                        @if($address)
                            <div :class="isLoading ? 'opacity-0' : 'opacity-100'" class="transition-all duration-500 ease-in-out delay-[1s]">
                                <x-button>{{ __('contact.form.submit') }}</x-button>
                            </div>
                        @else
                            <flux:button type="button" variant="primary" x-on:click="$flux.modal('damage').show()">{{ __('contact.form.submit') }}</flux:button>
                        @endif

                    </div>

                    <flux:modal name="damage" class="md:w-96">
                        <div class="space-y-6">
                            <div>
                                <flux:heading size="lg">{{ __('contact.form.damage_heading') }}</flux:heading>
                                <flux:text class="mt-2">{{ __('contact.form.damage_description') }}</flux:text>
                            </div>
                            <flux:input label="{{ __('contact.form.address') }}" badge="{{ __('form.required') }}" wire:model="data.address"/>
                            <div class="flex items-center">
                                <flux:spacer />
                                <flux:button type="button" wire:click="submitWithoutAddress" size="xs" variant="ghost">{{ __('contact.form.no_damage') }}</flux:button>
                                <flux:button type="button" wire:click="submitWithAddress" variant="primary">{{ __('contact.form.submit') }}</flux:button>
                            </div>
                        </div>
                    </flux:modal>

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
