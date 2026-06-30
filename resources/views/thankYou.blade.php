<x-layout>
    
    <div class="row justify-content-center align-items-center my-2">
        <div class="col-12 d-flex flex-column justify-content-center align-items-center">
            <h1 class="display-1 text-center text-or fw-bolder">MusicVerse</h1>
        </div>
    </div>
    <div class="row container-fluid flex-column justify-content-center align-items-center">
        <div class="col-12 col-md-6 my-4">
            <div class="box-bg rounded">
                <h3 class="display-4 text-center text-uppercase text-wh fw-semibold">Grazie per averci contattato!</h3>
                <p class="fs-5 text-center text-bl fw-semibold mt-4">Abbiamo ricevuto la tua richiesta. Controlla la tua casella di posta!</p>
            </div>
        </div>
        <a href="{{ route('homepage') }}" class="d-grid gap-2 col-6 mx-auto mt-5 d-flex justify-content-center align-items-center text-decoration-none">
                <button class="btn btn-custom" type="button">Torna alla home</button>
        </a>
    </div>
    
    
</x-layout>