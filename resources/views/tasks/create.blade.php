@extends('layouts.app')

@section('title', 'Create Task')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card p-4">

            <h3>Create New Task</h3>

            <p class="text-muted">
                Add a new task to your workspace.
            </p>

            <form action="{{ route('tasks.store') }}" method="POST">
                @include('tasks.form', ['buttonText' => 'Create Task'])
            </form>

        </div>
    </div>
</div>
@endsection