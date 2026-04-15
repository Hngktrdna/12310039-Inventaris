<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\Lending;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class ItemController extends Controller
{
    public function adminIndex(Request $request)
    {
        $query = Item::with('category');
        if ($request->search) {
            $query->where('name', 'like', '%'.$request->search.'%')
                  ->orWhereHas('category', fn($q) => $q->where('name', 'like', '%'.$request->search.'%'));
        }
        $items = $query->latest()->paginate(10);
        return view('admin.items.index', compact('items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:100',
            'category_id' => 'required|exists:categories,id',
            'total'       => 'required|integer|min:0',
        ]);
        Item::create([
            'name'        => $request->name,
            'category_id' => $request->category_id,
            'total'       => $request->total,
            'repair'      => 0,
        ]);
        return back()->with('success', 'Item added successfully.');
    }

    public function update(Request $request, Item $item)
    {
        $request->validate([
            'name'           => 'required|string|max:100',
            'category_id'    => 'required|exists:categories,id',
            'total'          => 'required|integer|min:0',
            'new_broke_item' => 'nullable|integer|min:0',
        ]);

        $newBroke = (int) $request->new_broke_item;
        $repair   = $item->repair + $newBroke;

        $item->update([
            'name'        => $request->name,
            'category_id' => $request->category_id,
            'total'       => $request->total,
            'repair'      => $repair,
        ]);
        return back()->with('success', 'Item updated successfully.');
    }

    public function destroy(Item $item)
    {
        $item->delete();
        return back()->with('success', 'Item deleted.');
    }

    // Admin lending detail
    public function lendingDetail(Item $item)
    {
        $lendings = $item->lendings()->with('editor')->latest()->get();
        return view('admin.items.lending_detail', compact('item', 'lendings'));
    }

    // Export Excel buat admin items
    public function exportExcel()
    {
        $items = Item::with('category')->get();

        $excelData = '<html><head><meta http-equiv="Content-Type" content="text/html; charset=utf-8" /></head><body>';
        $excelData .= '<table border="1">';
        $excelData .= '<tr>';
        $excelData .= '<th>Category</th>';
        $excelData .= '<th>Name Item</th>';
        $excelData .= '<th>Total</th>';
        $excelData .= '<th>Repair Total</th>';
        $excelData .= '<th>Last Updated</th>';
        $excelData .= '</tr>';

        foreach ($items as $item) {
            $repairDisplay = $item->repair > 0 ? $item->repair : '-';
            $lastUpdated   = $item->updated_at->format('d M Y');
            $excelData .= '<tr>';
            $excelData .= '<td>'.htmlspecialchars($item->category->name, ENT_QUOTES, 'UTF-8').'</td>';
            $excelData .= '<td>'.htmlspecialchars($item->name, ENT_QUOTES, 'UTF-8').'</td>';
            $excelData .= '<td>'.$item->total.'</td>';
            $excelData .= '<td>'.$repairDisplay.'</td>';
            $excelData .= '<td>'.$lastUpdated.'</td>';
            $excelData .= '</tr>';
        }

        $excelData .= '</table></body></html>';

        return Response::make($excelData, 200, [
            'Content-Type'        => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="items.xls"',
        ]);
    }

    // Staff items view
    public function staffIndex()
    {
        $items = Item::with('category')->latest()->get();
        return view('staff.items.index', compact('items'));
    }
}
