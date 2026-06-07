<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'comment' => 'required|string|max:500',
            'rating' => 'required|in:perfect,mantap,menarik,bagus,biasa',
        ]);

        // Only set user_id if user is authenticated
        if (auth()->check()) {
            $data['user_id'] = auth()->id();
        }

        $testimonial = Review::create($data);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'testimonial' => [
                    'id' => $testimonial->id,
                    'html' => view('testimonials.card', compact('testimonial'))->render(),
                ],
            ]);
        }

        return back()->with('success', 'Testimoni berhasil dikirim!');
    }

    public function load(Request $request)
    {
        $testimonials = Review::latest()->paginate(8);

        if (!$request->expectsJson()) {
            abort(404);
        }

        return response()->json([
            'html' => view('testimonials.cards', compact('testimonials'))->render(),
            'hasMore' => $testimonials->hasMorePages(),
        ]);
    }

    public function edit(Review $testimonial)
    {
        // Only logged-in users can edit their own testimonials
        // Guest testimonials cannot be edited
        if (!auth()->check() || $testimonial->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit testimoni ini.');
        }

        return view('testimonials.edit', compact('testimonial'));
    }

    public function update(Request $request, Review $testimonial)
    {
        // Only logged-in users can update their own testimonials
        // Guest testimonials cannot be updated
        if (!auth()->check() || $testimonial->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses untuk mengupdate testimoni ini.');
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'comment' => 'required|string|max:500',
            'rating' => 'required|in:perfect,mantap,menarik,bagus,biasa',
        ]);

        $testimonial->update($data);

        return redirect()->to(route('home') . '#testimonials')->with('success', 'Testimoni berhasil diperbarui!');
    }

    public function destroy(Review $testimonial)
    {
        // Only logged-in users can delete their own testimonials
        // Guest testimonials cannot be deleted by users
        if (!auth()->check() || $testimonial->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus testimoni ini.');
        }

        $testimonial->delete();

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Testimoni berhasil dihapus!',
            ]);
        }

        return back()->with('success', 'Testimoni berhasil dihapus!');
    }
}
