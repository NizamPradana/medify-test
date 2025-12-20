<?php

namespace App\Http\Controllers;

use App\Exports\MasterItemsExport;
use App\Models\Category;
use App\Models\MasterItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class MasterItemsController extends Controller
{
    public function index()
    {
        return view('master_items.index.index');
    }

    public function search(Request $request)
    {
        $kode = $request->kode;
        $nama = $request->nama;
        $hargamin = $request->hargamin;
        $hargamax = $request->hargamax;

        $data_search = MasterItem::query();

        if (!empty($kode)) $data_search = $data_search->where('kode', $kode);
        if (!empty($nama)) $data_search = $data_search->where('nama', 'LIKE', '%' . $nama . '%');
        if (!empty($hargamin)) $data_search = $data_search->where('harga_beli', '>=', $hargamin)->where('harga_beli', '<=', $hargamax);



        $data_search = $data_search->select('kode', 'nama', 'jenis', 'harga_beli', 'laba', 'supplier')->orderBy('id')->get();


        return json_encode([
            'status' => 200,
            'data' => $data_search
        ]);
    }

    public function formView($method, $id = 0)
    {
        $data['categories'] = Category::orderBy('nama')->get();
    
        if ($method == 'new') {
            $data['item'] = null;
        } else {
            $data['item'] = MasterItem::with('categories')->findOrFail($id);
        }
    
        $data['method'] = $method;
    
        return view('master_items.form.index', $data);
    }
    

    public function singleView($kode)
    {
        $data['data'] =  $data = MasterItem::with('categories')->where('kode', $kode)->firstOrFail();
        return view('master_items.single.index', $data);
    }

    public function formSubmit(Request $request, $method, $id = 0)
    {
        $request->validate([
            'nama'        => 'required',
            'harga_beli'  => 'required|numeric',
            'laba'        => 'required|numeric',
            'gambar'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($method == 'new') {
            $data_item = new MasterItem;
            $kode = MasterItem::count('id');
            $kode = $kode + 1;
            $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);
            sleep(3);

            $imageName = null;

            if ($request->hasFile('gambar')) {
                $imageName = time().'.'.$request->gambar->extension();
                $request->gambar->storeAs('public/images', $imageName);
            }

        } else {
            $data_item = MasterItem::findOrFail($id);
            $kode = $data_item->kode;
            $imageName = $data_item->gambar; 

            if ($request->hasFile('gambar')) {

                if ($data_item->gambar && Storage::exists('public/images/'.$data_item->gambar)) {
                    Storage::delete('public/images/'.$data_item->gambar);
                }

                $imageName = time().'.'.$request->gambar->extension();
                $request->gambar->storeAs('public/images', $imageName);
            }
        }

        $data_item->nama = $request->nama;
        $data_item->harga_beli = $request->harga_beli;
        $data_item->laba = $request->laba;
        $data_item->kode = $kode;
        $data_item->supplier = $request->supplier;
        $data_item->jenis = $request->jenis;
        $data_item->gambar       = $imageName;
        $data_item->save();

        if ($request->has('categories')) {
            $data_item->categories()->sync($request->categories);
        } else {
            $data_item->categories()->sync([]);
        }

        return redirect('master-items');
    }

    public function delete($id)
    {
        MasterItem::find($id)->delete();
        return redirect('master-items');
    }

    public function updateRandomData()
    {
        $data = MasterItem::get();
        foreach($data as $item)
        {
            $kode = $item->id;
            $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);

            $item->harga_beli = rand(100,1000000);
            $item->laba = rand(10,99);
            $item->kode = $kode;
            $item->supplier = $this->getRandomSupplier();
            $item->jenis = $this->getRandomJenis();
            $item->save();
        }
    }

    private function getRandomSupplier()
    {
        $array = ['Tokopaedi','Bukulapuk','TokoBagas','E Commurz','Blublu'];
        $random = rand(0,4);
        return $array[$random];
    }

    private function getRandomJenis()
    {
        $array = ['Obat','Alkes','Matkes','Umum','ATK'];
        $random = rand(0,4);
        return $array[$random];
    }



    public function exportExcel()
    {
        return Excel::download(
            new MasterItemsExport,
            'Master_Items.xlsx'
        );
    }


}
