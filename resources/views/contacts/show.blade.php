@extends('layouts.app')

@section('content')
    <h1>Contact Details</h1>

    <div class="card mt-3">
        <div class="card-body">
            <p><strong>ID:</strong> {{ $contact->id }}</p>
            <p><strong>Name:</strong> {{ $contact->name }}</p>
            <p><strong>Contact:</strong> {{ $contact->contact }}</p>
            <p><strong>Email:</strong> {{ $contact->email }}</p>
            <p><strong>Created At:</strong> {{ $contact->created_at }}</p>
            <p><strong>Updated At:</strong> {{ $contact->updated_at }}</p>
        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('contacts.index') }}" class="btn btn-secondary">Back to List</a>
        @auth
            <a href="{{ route('contacts.edit', $contact) }}" class="btn btn-warning">Edit</a>
            <form action="{{ route('contacts.destroy', $contact) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
            </form>
        @endauth
    </div>
@endsection
