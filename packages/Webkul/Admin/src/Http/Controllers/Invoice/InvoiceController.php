<?php

namespace Webkul\Admin\Http\Controllers\Invoice;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Event;
use Illuminate\View\View;
use Prettus\Repository\Criteria\RequestCriteria;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Webkul\Admin\DataGrids\Invoice\InvoiceDataGrid;
use Webkul\Admin\Http\Controllers\Controller;
use Webkul\Admin\Http\Requests\AttributeForm;
use Webkul\Admin\Http\Requests\MassDestroyRequest;
use Webkul\Admin\Http\Resources\InvoiceResource;
use Webkul\Core\Traits\PDFHandler;
use Webkul\Lead\Repositories\LeadRepository;
use Webkul\Invoice\Repositories\InvoiceRepository;

class InvoiceController extends Controller
{
    use PDFHandler;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(
        protected InvoiceRepository $invoiceRepository,
        protected LeadRepository $leadRepository
    ) {
        request()->request->add(['entity_type' => 'invoice']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): View|JsonResponse
    {
        if (request()->ajax()) {
            return datagrid(InvoiceDataGrid::class)->process();
        }

        return view('admin::invoice.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $lead = $this->leadRepository->find(request('id'));

        return view('admin::invoice.create', compact('lead'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AttributeForm $request): RedirectResponse
    {
        Event::dispatch('invoice.create.before');

        $invoice = $this->invoiceRepository->create($request->all());

        if (request('lead_id')) {
            $lead = $this->leadRepository->find(request('lead_id'));

            $lead->invoice()->attach($invoice->id);
        }

        Event::dispatch('invoice.create.after', $invoice);

        session()->flash('success', trans('admin::app.invoice.index.create-success'));

        return redirect()->route('admin.invoice.edit', ['id' => $invoice->id]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id): View
    {
        $invoice = $this->invoiceRepository->findOrFail($id);

        return view('admin::invoice.edit', compact('invoice'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AttributeForm $request, int $id): RedirectResponse
    {
        Event::dispatch('invoice.update.before', $id);

        $invoice = $this->invoiceRepository->update($request->all(), $id);

        $invoice->leads()->detach();

        if (request('lead_id')) {
            $lead = $this->leadRepository->find(request('lead_id'));

            $lead->invoice()->attach($invoice->id);
        }

        Event::dispatch('invoice.update.after', $invoice);

        session()->flash('success', trans('admin::app.invoice.index.update-success'));

        return redirect()->route('admin.invoice.index');
    }

    /**
     * Search the invoice.
     */
    public function search(): AnonymousResourceCollection
    {
        $invoice = $this->invoiceRepository
            ->pushCriteria(app(RequestCriteria::class))
            ->all();

        return InvoiceResource::collection($invoice);
    }

    /**
     * Remove the specified resource from storage.
     */
    // public function destroy(int $id): JsonResponse
    // {
    //     $this->invoiceRepository->findOrFail($id);

    //     try {
    //         Event::dispatch('invoice.delete.before', $id);

    //         $this->invoiceRepository->delete($id);

    //         Event::dispatch('invoice.delete.after', $id);

    //         return response()->json([
    //             'message' => trans('admin::app.invoice.index.delete-success'),
    //         ], 200);
    //     } catch (\Exception $exception) {
    //         return response()->json([
    //             'message' => trans('admin::app.invoice.index.delete-failed'),
    //         ], 400);
    //     }
    // }
    
        public function destroy(int $id): JsonResponse
    {
        $this->invoiceRepository->findOrFail($id);

        try {
            Event::dispatch('invoice.delete.before', $id);

            $this->invoiceRepository->delete($id);

            Event::dispatch('invoice.delete.after', $id);

            return response()->json([
                'message' => trans('admin::app.invoice.index.delete-success'),
            ], 200);
        } catch (\Exception $exception) {
            \Log::error("Invoice delete failed for ID {$id}: " . $exception->getMessage(), ['exception' => $exception]);

            return response()->json([
                'message' => trans('admin::app.invoice.index.delete-failed') . ': ' . $exception->getMessage(),
            ], 400);
        }
    }

    /**
     * Mass Delete the specified resources.
     */
    public function massDestroy(MassDestroyRequest $massDestroyRequest): JsonResponse
    {
        $invoice = $this->invoiceRepository->findWhereIn('id', $massDestroyRequest->input('indices'));

        try {
            foreach ($invoice as $invoice) {
                Event::dispatch('invoice.delete.before', $invoice->id);

                $this->invoiceRepository->delete($invoice->id);

                Event::dispatch('invoice.delete.after', $invoice->id);
            }

            return response()->json([
                'message' => trans('admin::app.invoice.index.delete-success'),
            ]);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => trans('admin::app.invoice.index.delete-failed'),
            ], 400);
        }
    }

    /**
     * Print and download the for the specified resource.
     */
    public function print($id): Response|StreamedResponse
    {
        $invoice = $this->invoiceRepository->findOrFail($id);

        return $this->downloadPDF(
            view('admin::invoice.pdf', compact('invoice'))->render(),
            'Invoice_'.$invoice->subject.'_'.$invoice->created_at->format('d-m-Y')
        );
    }
}
