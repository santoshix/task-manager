@extends('layouts.app')

@section('title', 'Edit Task')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card p-4">

            <h3>Edit Task</h3>

            <p class="text-muted">
                Update your task details.
            </p>

            <form action="{{ route('tasks.update', $task) }}" method="POST">
                @method('PUT')
                @include('tasks.form', ['buttonText' => 'Save Changes'])
            </form>

        </div>
    </div>
</div>
@endsection