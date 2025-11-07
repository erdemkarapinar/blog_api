<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Document;
use App\Http\Requests\StoreDocumentRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;


class DocumentController extends Controller
{
    use AuthorizesRequests;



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

            if ($request->hasFile('file')) {

                $document->clearMediaCollection('files');

                $media = $document
                    ->addMediaFromRequest('file')
                    ->toMediaCollection('files');
            }

            return response()->json([
                'message' => 'Döküman başarıyla güncellendi.',
                'document' => $document,
                'media' => $document->getMedia('files')
            ]);
        }

        public function destroy(Document $document)
        {
            $this->authorize('delete', $document);

            $document->delete();
            return response()->json(['message' => 'Silindi']);
        }


}
