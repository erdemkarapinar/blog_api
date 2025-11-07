<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Document;
use App\Http\Requests\StoreDocumentRequest;
use App\Http\Resources\DocumentResource;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;


class DocumentController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {   
        $filters = $request->all();
        
        $query = Document::with(['user','media'])
            ->where('user_id', auth()->id());

        if (!empty($filters['search'])) {
            $s = $filters['search'];
            $query->where(function($q) use ($s) {
                $q->where('name', 'like', "%$s%")
            });
        }


         if (!empty($filters['document'])) {
            $query->withAnyTags([$filters['document']]);
        }

        $document = $query->latest()->paginate(10);

        return response()->json([
            'success' => true,
            'data' => DocumentResource::collection($document),
            'meta' => [
                'current_page' => $document->currentPage(),
                'last_page' => $document->lastPage(),
                'per_page' => $document->perPage(),
                'total' => $document->total(),
            ]
        ]);
    }   

        public function store(StoreDocumentRequest $request)
        {
            $request->validated();

            $document = Document::create([
                'name' => $request->name,
                'user_id' => $request->user()->id,
            ]);

            $media = $document
                ->addMediaFromRequest('file')
                ->toMediaCollection('files');

            return response()->json([
                'message' => 'Döküman ve dosya başarıyla yüklendi.',
                'document' => $document,
                'media' => $media,
            ], 201);
        }

        public function show(Document $document)
        {
            $this->authorize('view', $document);

            return response()->json([
                'document' => $document,
                'media' => $document->getMedia('files')
            ]);
        }

        public function update(Request $request, Document $document)
        {
            $this->authorize('update', $document);

            $document->update($request->only('name'));
            return response()->json(['message' => 'Güncellendi']);
        }

        public function destroy(Document $document)
        {
            $this->authorize('delete', $document);

            $document->delete();
            return response()->json(['message' => 'Silindi']);
        }


}
