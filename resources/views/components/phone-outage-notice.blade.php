<div x-data x-init="$nextTick(() => $flux.modal('phone-outage-notice').show())">
    <flux:modal name="phone-outage-notice" class="md:w-xl" data-testid="phone-outage-notice">
        <div class="space-y-4 text-logo-950 dark:text-white">
            <div class="flex items-start gap-3">
                <flux:icon.exclamation-triangle class="size-8 shrink-0 text-amber-500"/>
                <flux:heading size="lg" class="!mb-0">Wichtiger Hinweis – Telefonische Erreichbarkeit</flux:heading>
            </div>

            <p>Aufgrund eines Wasserschadens in unserem Büro ist unsere Telefonanlage derzeit außer Betrieb.</p>

            <p>Wir arbeiten mit Hochdruck daran, unsere telefonische Erreichbarkeit schnellstmöglich wiederherzustellen.</p>

            <p>
                Bitte kontaktieren Sie uns in der Zwischenzeit per E-Mail
                (<a href="mailto:office@bereal-immobilien.at" class="underline font-semibold">office@bereal-immobilien.at</a>).
                Wir kümmern uns selbstverständlich weiterhin um Ihre Anliegen.
            </p>

            <p>Wir entschuldigen uns für die entstandenen Unannehmlichkeiten und bedanken uns für Ihr Verständnis.</p>

            <p class="font-semibold">Ihr be real Team</p>

            <div class="flex justify-end">
                <flux:modal.close>
                    <flux:button variant="primary">Verstanden</flux:button>
                </flux:modal.close>
            </div>
        </div>
    </flux:modal>
</div>
