<x-admin::layouts>
    <x-slot:title>
        @lang('admin::app.invoice.index.title')
    </x-slot>

    <v-invoice>
        <div class="flex flex-col gap-4">
            <div class="flex items-center justify-between rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                <div class="flex flex-col gap-2">
                    <div class="flex cursor-pointer items-center">
                        <!-- Bredcrumbs -->
                        <x-admin::breadcrumbs name="invoice" />
                    </div>
        
                    <div class="text-xl font-bold dark:text-white">
                        @lang('admin::app.invoice.index.title')
                    </div>
                </div>
        
                <div class="flex items-center gap-x-2.5">
                    <!-- Create button for Invoice -->
                    <div class="flex items-center gap-x-2.5">
                        @if (bouncer()->hasPermission('invoice.create'))
                            <a 
                                href="{{ route('admin.invoice.create') }}"
                                class="primary-button"
                            >
                                @lang('admin::app.invoice.index.create-btn')
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        
            <!-- DataGrid Shimmer -->
            <x-admin::shimmer.datagrid />
        </div>
    </v-invoice>

    @pushOnce('scripts')
        <script
            type="text/x-template"
            id="v-invoice-template"
        >
            <div class="flex flex-col gap-4">
                <div class="flex items-center justify-between rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                    <div class="flex flex-col gap-2">
                        <div class="flex cursor-pointer items-center">
                            <!-- Bredcrumbs -->
                            <x-admin::breadcrumbs name="invoice" />
                        </div>
            
                        <div class="text-xl font-bold dark:text-white">
                            @lang('admin::app.invoice.index.title')
                        </div>
                    </div>

                    <div class="flex items-center gap-x-2.5">
                        <!-- Create button for person -->
                        <div class="flex items-center gap-x-2.5">
                            {!! view_render_event('admin.invoice.index.create_button.before') !!}
                            
                            @if (bouncer()->hasPermission('invoice.create'))
                                <a 
                                    href="{{ route('admin.invoice.create') }}"
                                    class="primary-button"
                                >
                                    @lang('admin::app.invoice.index.create-btn')
                                </a>
                            @endif
            
                            {!! view_render_event('admin.invoice.index.create_button.after') !!}
                        </div>
                    </div>
                </div>
            
                {!! view_render_event('admin.invoice.index.datagrid.before') !!}
            
                <!-- DataGrid -->
                <x-admin::datagrid :src="route('admin.invoice.index')" />

                {!! view_render_event('admin.invoice.index.datagrid.after') !!}
            </div>
        </script>

        <script type="module">
            app.component('v-invoice', {
                template: '#v-invoice-template',
            });
        </script>
    @endPushOnce
</x-admin::layouts>
