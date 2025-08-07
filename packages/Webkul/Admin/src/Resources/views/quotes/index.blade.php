<x-admin::layouts>
    <x-slot:title>
        @lang('admin::app.quotes.index.title')
    </x-slot>
<input type="hidden" name="_token" value="<?=csrf_token()?>" autocomplete="off">
    <v-quote>
        <div class="flex flex-col gap-4">
            <div class="flex items-center justify-between rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                <div class="flex flex-col gap-2">
                    <div class="flex cursor-pointer items-center">
                        <!-- Bredcrumbs -->
                        <x-admin::breadcrumbs name="quotes" />
                    </div>
        
                    <div class="text-xl font-bold dark:text-white">
                        @lang('admin::app.quotes.index.title')
                    </div>
                </div>
        
                <div class="flex items-center gap-x-2.5">
                    <!-- Generate Invoice button for Quote -->
                    <div class="flex items-center gap-x-2.5">
                        @if (bouncer()->hasPermission('quotes.generateinvoice'))
                            <a href="{{ route('admin.quotes.generateinvoice') }}" 
                               class="secondary-button generate-invoice-btn"
                               style="display: none;">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 20V4m0 0l-6 6m6-6l6 6" />
                                </svg>
                                @lang('admin::app.quotes.index.generate-btn')
                            </a>
                        @endif
                    </div>
                    <!-- Create button for Quote -->
                    <div class="flex items-center gap-x-2.5">
                        @if (bouncer()->hasPermission('quotes.create'))
                            <a 
                                href="{{ route('admin.quotes.create') }}"
                                class="primary-button"
                            >
                                @lang('admin::app.quotes.index.create-btn')
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        
            <!-- DataGrid Shimmer -->
            <x-admin::shimmer.datagrid />
        </div>
    </v-quote>

    @pushOnce('scripts')
        <script
            type="text/x-template"
            id="v-quote-template"
        >
            <div class="flex flex-col gap-4">
                <div class="flex items-center justify-between rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                    <div class="flex flex-col gap-2">
                        <div class="flex cursor-pointer items-center">
                            <!-- Bredcrumbs -->
                            <x-admin::breadcrumbs name="quotes" />
                        </div>
            
                        <div class="text-xl font-bold dark:text-white">
                            @lang('admin::app.quotes.index.title')
                        </div>
                    </div>

                    <div class="flex items-center gap-x-2.5">
                                            <div class="flex items-center gap-x-2.5">
                        @if (bouncer()->hasPermission('quotes.generateinvoice'))
                            <a href="{{ route('admin.quotes.generateinvoice') }}" 
                               class="secondary-button generate-invoice-btn"
                               style="display: none;">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 20V4m0 0l-6 6m6-6l6 6" />
                                </svg>
                                @lang('admin::app.quotes.index.generate-btn')
                            </a>
                        @endif
                    </div>
                        <!-- Create button for person -->
                        <div class="flex items-center gap-x-2.5">
                            {!! view_render_event('admin.quotes.index.create_button.before') !!}
                            
                            @if (bouncer()->hasPermission('quotes.create'))
                                <a 
                                    href="{{ route('admin.quotes.create') }}"
                                    class="primary-button"
                                >
                                    @lang('admin::app.quotes.index.create-btn')
                                </a>
                            @endif
            
                            {!! view_render_event('admin.quotes.index.create_button.after') !!}
                        </div>
                    </div>
                </div>
            
                {!! view_render_event('admin.quotes.index.datagrid.before') !!}
            
                <!-- DataGrid -->
                <x-admin::datagrid :src="route('admin.quotes.index')" />

                {!! view_render_event('admin.quotes.index.datagrid.after') !!}
            </div>
        </script>
    
    <script>
document.addEventListener('DOMContentLoaded', function() {    
    // Get CSRF token from meta tag
    // const csrfToken = document.querySelector('[name="_token"]').getAttribute('content');
 const csrfToken = document.querySelector('[name="_token"]').value;

    // Toggle Generate Invoice button visibility
    document.addEventListener('change', function(e) {
        if (e.target.matches('input[type="checkbox"]')) {
            const generateBtn = document.querySelector('.generate-invoice-btn');
            if (!generateBtn) return;
            
            const checkedBoxes = document.querySelectorAll('input[type="checkbox"].peer.hidden:checked');
            generateBtn.style.display = checkedBoxes.length > 0 ? 'inline-flex' : 'none';
        }
    });

    // Handle Generate Invoice click
    document.addEventListener('click', function(e) {
        if (e.target.closest('.generate-invoice-btn')) {
            e.preventDefault();
            const generateBtn = e.target.closest('.generate-invoice-btn');
            const checkedBoxes = document.querySelectorAll('input[type="checkbox"].peer.hidden:checked');
            
            if (checkedBoxes.length === 0) {
                alert('Please select at least one quote');
                return;
            }
            
const quoteIds = Array.from(checkedBoxes)
    .map(checkbox => checkbox.value)
    .filter(value => value !== null && value !== "on");
                
            fetch(generateBtn.href, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
    body: JSON.stringify({ quote_ids: quoteIds.map(id => parseInt(id)) })
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    window.location.reload();
                } else {
                    alert(data.message || 'An error occurred');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while generating invoices');
            });
        }
    });
});
</script>

        <script type="module">
            app.component('v-quote', {
                template: '#v-quote-template',
            });
        </script>
    @endPushOnce
</x-admin::layouts>
