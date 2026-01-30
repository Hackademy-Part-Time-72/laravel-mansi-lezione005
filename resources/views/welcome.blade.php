<x-app>
    <div class="container mt-5">
        <form action="{{ route('invia-al-server') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="inputUsername" class="form-label">Username</label>
                <input type="text" class="form-control" id="inputUsername" name="username" value="{{ old('username') }}">
                @error('username')
                    {{ $message }}
                @enderror
            </div>
            <div class="mb-3">
                <label for="inputEmail" class="form-label">Indirizzo Email</label>
                <input type="email" class="form-control" id="inputEmail" name="email" value="{{ old('email') }}">
                @error('email')
                    {{ $message }}
                @enderror
            </div>
            <div class="mb-3">
                <label for="inputPassword" class="form-label">Password</label>
                <input type="password" class="form-control" id="inputPassword" name="password">
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="check">
                <label class="form-check-label" for="check">Ricordami</label>
            </div>
            {{-- <button type="button" class="btn btn-primary">Accedi</button> --}}
            <button type="submit" class="btn btn-primary">Registrati</button>
            <button type="reset" class="btn btn-warning">Azzera</button>
        </form>
    </div>
</x-app>
