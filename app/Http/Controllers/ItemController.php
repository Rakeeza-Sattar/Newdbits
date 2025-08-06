
<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:admin|super-admin');
    }

    public function index()
    {
        $items = Item::paginate(10);
        return view('items.index', compact('items'));
    }

    public function create()
    {
        return view('items.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'hs_code' => 'required|string|max:255',
            'product_name' => 'required|string|max:255',
            'product_description' => 'required|string',
            'rate' => 'required|numeric',
            'uom' => 'required|string|max:255',
            'values_sale_excluding_st' => 'required|numeric',
            'fixed_notified_value_or_retail_price' => 'required|numeric',
            'sales_tax_applicable' => 'required|numeric',
            'sales_tax_withheld_at_source' => 'required|numeric',
            'extra_tax' => 'required|numeric',
            'further_tax' => 'required|numeric',
            'sro_schedule_no' => 'required|string|max:255',
            'fedd_payable' => 'required|numeric',
            'sro_item_serial_number' => 'required|string|max:255'
        ]);

        Item::create($request->all());
        return redirect()->route('items.index')->with('success', 'Item created successfully.');
    }

    public function show(Item $item)
    {
        return view('items.show', compact('item'));
    }

    public function edit(Item $item)
    {
        return view('items.edit', compact('item'));
    }

    public function update(Request $request, Item $item)
    {
        $request->validate([
            'hs_code' => 'required|string|max:255',
            'product_name' => 'required|string|max:255',
            'product_description' => 'required|string',
            'rate' => 'required|numeric',
            'uom' => 'required|string|max:255',
            'values_sale_excluding_st' => 'required|numeric',
            'fixed_notified_value_or_retail_price' => 'required|numeric',
            'sales_tax_applicable' => 'required|numeric',
            'sales_tax_withheld_at_source' => 'required|numeric',
            'extra_tax' => 'required|numeric',
            'further_tax' => 'required|numeric',
            'sro_schedule_no' => 'required|string|max:255',
            'fedd_payable' => 'required|numeric',
            'sro_item_serial_number' => 'required|string|max:255'
        ]);

        $item->update($request->all());
        return redirect()->route('items.index')->with('success', 'Item updated successfully.');
    }

    public function destroy(Item $item)
    {
        $item->delete();
        return redirect()->route('items.index')->with('success', 'Item deleted successfully.');
    }
}
