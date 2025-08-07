{!! view_render_event('admin.leads.view.person.before', ['lead' => $entity]) !!}

<div>
    @if (isset($entity->person->contact_numbers[0]['value']) && !empty($entity->person->contact_numbers[0]['value']))
        @php
            $firstContactNumber = $entity->person->contact_numbers[0]['value'];
        @endphp
            <a href="https://wa.me/{{ $firstContactNumber }}?text=Hi%2C%20Thank%20you%20for%20enquiring%20with%20us.%20We%27re%20here%20to%20serve%20you." target="_blank">

        <button
            class="flex h-[74px] w-[84px] flex-col items-center justify-center gap-1 rounded-lg border border-transparent bg-green-200 font-medium text-green-900 transition-all hover:border-green-400"
        >
                <span class="icon-whatsapp text-2xl dark:!text-green-900"></span>

            @lang('admin::app.components.activities.actions.whatsapp.btn')

        </button>
                    </a>

    @endif
</div>