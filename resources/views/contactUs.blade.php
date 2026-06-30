<x-layout>
    
    <div class="row justify-content-center align-items-center my-2">
        <div class="col-12 d-flex flex-column justify-content-center align-items-center">
            <h1 class="display-1 text-center text-or fw-bolder">MusicVerse</h1>
            <h3 class="display-4 text-center text-uppercase text-or fw-semibold">Contact Us</h3>
        </div>
    </div>
    <div class="row container-fluid justify-content-center align-items-center">
        <div class="col-12 col-md-6 my-4">
            <form class="box-bg rounded" method="POST" action="{{ route('contactUs.submit') }}">
                @csrf
                <div class="mb-3">
                    <label for="username" class="form-label">Inserire nome completo: </label>
                    <input type="text" class="form-control" id="username" name="username">
                </div>
                <div class="mb-3">
                    <label for="useremail" class="form-label">Inserire indirizzo e-mail: </label>
                    <input type="email" class="form-control" id="useremail" aria-describedby="emailHelp" name="useremail">
                </div>
                <div class="mb-3">
                    <label for="usermessage" class="form-label">Inserire il messaggio: </label>
                    <textarea name="usermessage" class="form-control" id="usermessage" cols="30" rows="10"></textarea>
                </div>
                <div class="d-flex justify-content-center align-items-center">
                    <button type="submit" class="btn btn-form">Invia</button>
                </div>
            </form>
        </div>
    </div>
    
    
</x-layout>