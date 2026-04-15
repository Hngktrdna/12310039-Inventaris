<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Lending;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;

class LendingController extends Controller
{
    public function index(Request $request)
    {
        $query = Lending::with(['item.category', 'editor', 'returnedBy']);
        if ($request->search) {
            $query->where('borrower_name', 'like', '%'.$request->search.'%')
                  ->orWhereHas('item', fn($q) => $q->where('name', 'like', '%'.$request->search.'%'));
        }
        $lendings = $query->latest()->paginate(10);
        $items = Item::with('category')->get()->map(function($i) {
            return [
                'id' => $i->id,
                'name' => $i->name,
                'category' => $i->category->name,
                'available' => $i->available
            ];
        })->values();
        return view('staff.lending.index', compact('lendings', 'items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'borrower_name'   => 'required|string|max:100',
            'notes'           => 'nullable|string|max:200',
            'date'            => 'required|date',
            'items'           => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.total'   => 'required|integer|min:1',
        ]);

        foreach ($request->items as $row) {
            $item      = Item::findOrFail($row['item_id']);
            $available = $item->available;

            if ($row['total'] > $available) {
                return back()->withErrors(['items' => "Total item more than available for: {$item->name}"]);
            }

            Lending::create([
                'item_id'       => $row['item_id'],
                'total'         => $row['total'],
                'borrower_name' => $request->borrower_name,
                'notes'         => $request->notes,
                'date'          => $request->date,
                'return_date'   => null,
                'edited_by'     => Auth::id(),
            ]);
        }

        return back()->with('success', 'Lending recorded successfully.');
    }

    public function returnItem(Lending $lending)
    {
        if ($lending->return_date) {
            return back()->with('error', 'Item already returned.');
        }
        $lending->update([
            'return_date' => now()->toDateString(),
            'returned_by' => Auth::id(),
        ]);
        return back()->with('success', 'Item is returned!');
    }

    public function destroy(Lending $lending)
    {
        $lending->delete();
        return back()->with('success', 'Lending deleted.');
    }

    public function exportExcel()
    {
        $lendings  = Lending::with(['item.category', 'editor', 'returnedBy'])->get();
        $excelData = '<html><head><meta http-equiv="Content-Type" content="text/html; charset=utf-8" /></head><body>';
        $excelData .= '<table border="1">';
        $excelData .= '<tr>';
        $excelData .= '<th>Item</th>';
        $excelData .= '<th>Total</th>';
        $excelData .= '<th>Name</th>';
        $excelData .= '<th>Ket</th>';
        $excelData .= '<th>Date</th>';
        $excelData .= '<th>Return Date</th>';
        $excelData .= '<th>Edited By</th>';
        $excelData .= '<th>Returned By</th>';
        $excelData .= '</tr>';

        foreach ($lendings as $l) {
            $returnDate = $l->return_date ? $l->return_date->format('d M Y') : '-';
            $excelData .= '<tr>';
            $excelData .= '<td>'.htmlspecialchars($l->item->name, ENT_QUOTES, 'UTF-8').'</td>';
            $excelData .= '<td>'.$l->total.'</td>';
            $excelData .= '<td>'.htmlspecialchars($l->borrower_name, ENT_QUOTES, 'UTF-8').'</td>';
            $excelData .= '<td>'.htmlspecialchars($l->notes, ENT_QUOTES, 'UTF-8').'</td>';
            $excelData .= '<td>'.$l->date->format('d M Y').'</td>';
            $excelData .= '<td>'.$returnDate.'</td>';
            $excelData .= '<td>'.htmlspecialchars($l->editor->name, ENT_QUOTES, 'UTF-8').'</td>';
            $excelData .= '<td>'.htmlspecialchars(optional($l->returnedBy)->name ?? '-', ENT_QUOTES, 'UTF-8').'</td>';
            $excelData .= '</tr>';
        }

        $excelData .= '</table></body></html>';

        return Response::make($excelData, 200, [
            'Content-Type'        => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="lendings.xls"',
        ]);
    }
}
