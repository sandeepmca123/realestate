<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    // List FAQs
    public function index() {
        $faqs = Faq::orderBy('_id','desc')->paginate(10);
        return view('admin.faqs.index', compact('faqs'));
    }

    // create
    public function create() {
        return view('admin.faqs.create');
    }

    // Store 
    public function store(Request $request) {
        $request->validate([
            'question' => 'required',
            'answer' => 'required'
        ]);
        Faq::create($request->all());
        return redirect()->route('admin.faqs.index')->with('success','FAQ added successfully!');
    }

    // Edit 
    public function edit($id) {
        $faq = Faq::findOrFail($id);
        return view('admin.faqs.edit', compact('faq'));
    }

    // Update
    public function update(Request $request, $id) {
        $faq = Faq::findOrFail($id);
        $faq->update($request->all());
        return redirect()->route('admin.faqs.index')->with('success','FAQ updated successfully!');
    }

    // Delete 
    public function destroy($id) {
        Faq::findOrFail($id)->delete();
        return redirect()->route('admin.faqs.index')->with('success','FAQ deleted successfully!');
    }
}