<x-admin::layouts>
    <x-slot:title>
        @lang('admin::app.leads.import.title')
    </x-slot>

    {!! view_render_event('admin.leads.import.form.before') !!}

    <!-- Import Lead Form -->
    <x-admin::form :action="route('admin.leads.import')" enctype="multipart/form-data">
        <div class="flex flex-col gap-4">
            <!-- Header -->
            <div class="flex items-center justify-between rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                <div class="flex flex-col gap-2">
                    <div class="flex cursor-pointer items-center">
                        <!-- Breadcrumbs -->
                        <x-admin::breadcrumbs name="leads.import" />
                    </div>

                    <div class="text-xl font-bold dark:text-white">
                        @lang('admin::app.leads.import.title')
                    </div>
                </div>
            </div>

            <!-- Import Form Content -->
            <div class="box-shadow flex flex-col gap-4 rounded-lg border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900 max-xl:flex-wrap">
                {!! view_render_event('admin.leads.import.form_controls.before') !!}
                
                <div class="flex flex-col gap-4 px-4 py-2">
                    {!! view_render_event('admin.leads.import.details.before') !!}

                    <!-- File Upload Section -->
                    <div class="flex flex-col gap-4" id="import-file">
                        <div class="w-full">
                            <x-admin::form.control-group>
                                <x-admin::form.control-group.label>
                                    @lang('admin::app.leads.import.file-info')
                                </x-admin::form.control-group.label>
                                
                                <div class="flex items-center gap-4">
                                    <div class="w-1/4">
                                        <x-admin::form.control-group.control
                                            type="file"
                                            name="file"
                                            rules="required"
                                            class="w-full"
                                        />
                                        <x-admin::form.control-group.error
                                            control-name="file"
                                        />
                                    </div>
                                    
                                    <button type="submit" class="primary-button whitespace-nowrap px-4 py-2">
                                        @lang('admin::app.leads.import.import-btn')
                                    </button>
                                </div>
                                
                            </x-admin::form.control-group>
                        </div>

                         <div class="mt-4 flex items-center text-sm text-gray-600 dark:text-gray-300">
                                <a 
                                    href="{{ route('admin.leads.import.download_template') }}" 
                                    class="inline-flex items-center gap-1 rounded bg-blue-600 px-3 py-1.5 secondary-button hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                    </svg>
                                    @lang('admin::app.leads.import.download-template')
                                </a>
                            </div>

                            <!-- Import Instructions -->
                            <div class="mt-6 rounded-lg border border-gray-200 bg-white p-4 text-sm dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                            <h2 class="mb-2 text-lg font-semibold text-gray-800 dark:text-white">Instructions</h2>
                            <p class="mb-4 font-medium text-gray-700 dark:text-gray-300">
                                Carefully follow the instructions before importing the lead file.<br>
                                The columns of the CSV file should be in the following order.
                            </p>

                            <div class="overflow-x-auto">
                                <table class="min-w-full border border-collapse text-left text-sm dark:border-gray-700">
                                    <thead>
                                        <tr class="bg-gray-100 dark:bg-gray-800">
                                            <th class="border px-4 py-2 dark:border-gray-700">Column Number</th>
                                            <th class="border px-4 py-2 dark:border-gray-700">Column Name</th>
                                            <th class="border px-4 py-2 dark:border-gray-700">Instruction</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="border px-4 py-2 dark:border-gray-700">1</td>
                                            <td class="border px-4 py-2 dark:border-gray-700">Lead Title <span class="text-red-500">(Required)</span></td>
                                            <td class="border px-4 py-2 dark:border-gray-700">A descriptive title for the lead</td>
                                        </tr>
                                        <tr>
                                            <td class="border px-4 py-2 dark:border-gray-700">2</td>
                                            <td class="border px-4 py-2 dark:border-gray-700">Lead Description <span class="text-gray-500">(Optional)</span></td>
                                            <td class="border px-4 py-2 dark:border-gray-700">Detailed information about the lead</td>
                                        </tr>
                                        <tr>
                                            <td class="border px-4 py-2 dark:border-gray-700">3</td>
                                            <td class="border px-4 py-2 dark:border-gray-700">Lead Value<span class="text-red-500">(Required)</span></td>
                                            <td class="border px-4 py-2 dark:border-gray-700">Monetary value of the lead</td>
                                        </tr>
                                        <tr>
                                            <td class="border px-4 py-2 dark:border-gray-700">4</td>
                                            <td class="border px-4 py-2 dark:border-gray-700">Lead Source <span class="text-red-5000">(Required)</span></td>
                                            <td class="border px-4 py-2 dark:border-gray-700">How the lead was acquired (e.g., website, referral, etc.)</td>
                                        </tr>
                                        <tr>
                                            <td class="border px-4 py-2 dark:border-gray-700">5</td>
                                            <td class="border px-4 py-2 dark:border-gray-700">Pipeline Stage Type <span class="text-red-500">(Required)</span></td>
                                            <td class="border px-4 py-2 dark:border-gray-700">
                                                Available Options:<br>
                                                <strong>1 = New</strong>,<br>
                                                <strong>2 = Follow-up</strong>,<br>
                                                <strong>3 = Prospect</strong>,<br>
                                                <strong>4 = Negotiation</strong>,<br>
                                                <strong>5 = Won</strong>,<br>
                                                <strong>6 = Lost</strong>,<br>
                                                <strong>7 = Waiting-for-approval</strong>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="border px-4 py-2 dark:border-gray-700">6</td>
                                            <td class="border px-4 py-2 dark:border-gray-700">Expected Close Date <span class="text-red-500">(Required)</span></td>
                                            <td class="border px-4 py-2 dark:border-gray-700">Date when the lead is expected to close (YYYY-MM-DD format)</td>
                                        </tr>
                                        <tr>
                                            <td class="border px-4 py-2 dark:border-gray-700">7</td>
                                            <td class="border px-4 py-2 dark:border-gray-700">Type (New/Old Business) <span class="text-gray-500">(Optional)</span></td>
                                            <td class="border px-4 py-2 dark:border-gray-700">Specify if this is new or existing business</td>
                                        </tr>
                                        <tr>
                                            <td class="border px-4 py-2 dark:border-gray-700">8</td>
                                            <td class="border px-4 py-2 dark:border-gray-700">Business Type <span class="text-red-500">(Required)</span></td>
                                            <td class="border px-4 py-2 dark:border-gray-700">
                                                Available Options:<br>
                                                <strong>1 = Product</strong>,<br>
                                                <strong>2 = Service</strong>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="border px-4 py-2 dark:border-gray-700">9</td>
                                            <td class="border px-4 py-2 dark:border-gray-700">Contact Name <span class="text-red-500">(Required)</span></td>
                                            <td class="border px-4 py-2 dark:border-gray-700">Primary contact person's full name</td>
                                        </tr>
                                        <tr>
                                            <td class="border px-4 py-2 dark:border-gray-700">10</td>
                                            <td class="border px-4 py-2 dark:border-gray-700">Contact Email <span class="text-red-500">(Required)</span></td>
                                            <td class="border px-4 py-2 dark:border-gray-700">Contact person's email address</td>
                                        </tr>
                                        <tr>
                                            <td class="border px-4 py-2 dark:border-gray-700">11</td>
                                            <td class="border px-4 py-2 dark:border-gray-700">Email Type <span class="text-gray-500">(Optional)</span></td>
                                            <td class="border px-4 py-2 dark:border-gray-700">
                                                Available Options:<br>
                                                <strong>Home</strong> or <strong>Work</strong>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="border px-4 py-2 dark:border-gray-700">12</td>
                                            <td class="border px-4 py-2 dark:border-gray-700">Contact Number <span class="text-gray-500">(Optional)</span></td>
                                            <td class="border px-4 py-2 dark:border-gray-700">Contact person's phone number</td>
                                        </tr>
                                        <tr>
                                            <td class="border px-4 py-2 dark:border-gray-700">13</td>
                                            <td class="border px-4 py-2 dark:border-gray-700">Contact Number Type <span class="text-gray-500">(Optional)</span></td>
                                            <td class="border px-4 py-2 dark:border-gray-700">
                                                Available Options:<br>
                                                <strong>Home</strong> or <strong>Work</strong>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="border px-4 py-2 dark:border-gray-700">14</td>
                                            <td class="border px-4 py-2 dark:border-gray-700">Organization Name <span class="text-gray-500">(Optional)</span></td>
                                            <td class="border px-4 py-2 dark:border-gray-700">Company or organization name</td>
                                        </tr>
                                        <tr>
                                            <td class="border px-4 py-2 dark:border-gray-700">15</td>
                                            <td class="border px-4 py-2 dark:border-gray-700">Organization Address <span class="text-gray-500">(Optional)</span></td>
                                            <td class="border px-4 py-2 dark:border-gray-700">Complete address of the organization</td>
                                        </tr>
                                        <tr>
                                            <td class="border px-4 py-2 dark:border-gray-700">16</td>
                                            <td class="border px-4 py-2 dark:border-gray-700">Product Name <span class="text-gray-500">(Optional)</span></td>
                                            <td class="border px-4 py-2 dark:border-gray-700">Relevant product name (if business type is product)</td>
                                        </tr>
                                        <tr>
                                            <td class="border px-4 py-2 dark:border-gray-700">17</td>
                                            <td class="border px-4 py-2 dark:border-gray-700">Quantity <span class="text-gray-500">(Optional)</span></td>
                                            <td class="border px-4 py-2 dark:border-gray-700">Number of units/products</td>
                                        </tr>
                                        <tr>
                                            <td class="border px-4 py-2 dark:border-gray-700">18</td>
                                            <td class="border px-4 py-2 dark:border-gray-700">Price <span class="text-gray-500">(Optional)</span></td>
                                            <td class="border px-4 py-2 dark:border-gray-700">Unit price</td>
                                        </tr>
                                        <tr>
                                            <td class="border px-4 py-2 dark:border-gray-700">19</td>
                                            <td class="border px-4 py-2 dark:border-gray-700">Amount <span class="text-gray-500">(Optional)</span></td>
                                            <td class="border px-4 py-2 dark:border-gray-700">Total amount (quantity × price)</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {!! view_render_event('admin.leads.import.details.after') !!}
                </div>
                
                {!! view_render_event('admin.leads.import.form_controls.after') !!}
            </div>
        </div>
    </x-admin::form>

    {!! view_render_event('admin.leads.import.form.after') !!}
</x-admin::layouts>