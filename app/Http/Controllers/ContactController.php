<?php

namespace App\Http\Controllers;

use App\ApiResponseTrait;
use App\Http\Requests\Contact\StoreContactRequest;
use App\Http\Requests\Contact\UpdateContactRequest;
use App\Http\Resources\ContactResource;
use App\Models\Contact;
use Illuminate\Http\JsonResponse;

class ContactController extends Controller
{
    use ApiResponseTrait;

    public function index(): JsonResponse
    {
        return $this->successResponse(
            ContactResource::collection(Contact::all()),
            'Список контактов получен');
    }
    public function show(Contact $contact): JsonResponse
    {
        return $this->successResponse(
            new ContactResource($contact),
            'Контакт получен'
        );
    }
    public function store(StoreContactRequest $request): JsonResponse
    {
        return $this->successResponse(
            new ContactResource(Contact::create($request->validated())),
            'Контакт создан',
            201
        );
    }
    public function update(Contact $contact, UpdateContactRequest $request): JsonResponse
    {
        $contact->update($request->validated());
        return $this->successResponse(
            new ContactResource($contact),
            'Контакт обновлен'
        );
    }
    public function destroy(Contact $contact): JsonResponse
    {
        $contact->delete();
        return $this->successResponse(
            null,
            null,
            204
        );
    }
}
