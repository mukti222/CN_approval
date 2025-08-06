@extends('master')
@section('content')

<style>
.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background: rgba(0,0,0,0.6);
    z-index: 9999;
    display: flex;
    justify-content: center;
    align-items: center;
}

.modal-box {
    background: white;
    width: 30vw;
    height: 30vh;
    min-width: 300px;
    min-height: 200px;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 10px 20px rgba(0,0,0,0.25);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    text-align: center;
}

.modal-box p {
    margin: 10px 0;
}

.modal-actions {
    display: flex;
    justify-content: center;
    gap: 15px;
}

.modal-actions button {
    padding: 8px 16px;
    border: none;
    font-weight: bold;
    border-radius: 6px;
    cursor: pointer;
}

.modal-actions .yes {
    background-color: green;
    color: white;
}

.modal-actions .no {
    background-color: red;
    color: white;
}
</style>

<div class="modal-overlay">
    <div class="modal-box">
        <div>
            <p>{{ $message }}</p>
            <p>Apakah Anda ingin login ulang?</p>
        </div>
        <div class="modal-actions">
        <form method="POST" action="{{ route('force.logout') }}" style="display: inline;">
            @csrf
            <button type="submit" style="background-color: green; color: white;">Yes</button>
        </form>
            <button class="no" onclick="window.history.back()">No</button>
        </div>
    </div>
</div>

@endsection
