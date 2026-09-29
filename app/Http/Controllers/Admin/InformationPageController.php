<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InformationPage;
use Illuminate\Http\Request;

class InformationPageController extends Controller
{
    /**
     * Menampilkan semua halaman Information.
     */
    public function index()
    {
        $pages = InformationPage::orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.information.index', compact('pages'));
    }


    /**
     * Menampilkan form edit.
     */
    public function edit(InformationPage $information)
    {
        return view('admin.information.edit', [
            'information' => $information,
        ]);
    }


    /**
     * Menyimpan perubahan Information.
     */
    public function update(Request $request, InformationPage $information)
    {
        $validated = $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'content' => [
                'required',
                'string',
            ],

            'status' => [
                'required',
                'boolean',
            ],

            'sort_order' => [
                'required',
                'integer',
                'min:0',
            ],
        ]);


        $information->update([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'status' => $validated['status'],
            'sort_order' => $validated['sort_order'],
        ]);


        return redirect()
            ->route('admin.information.index')
            ->with(
                'success',
                'Information berhasil diperbarui.'
            );
    }
}