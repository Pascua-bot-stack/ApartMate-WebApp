@extends('layouts.frontend.app')

@section('title','Register')
    
@section('content')
{{-- <div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Register') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="form-group row">
                            <label for="name" class="col-md-4 col-form-label text-md-right">{{ __('Name') }}</label>

                            <div class="col-md-6">
                                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>

                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>


                        <div class="form-group row"> 
                            <label for="name" class="col-md-4 col-form-label text-md-right">{{ __('Username') }}</label>

                            <div class="col-md-6">
                                <input id="username" type="text" class="form-control @error('username') is-invalid @enderror" name="username" value="{{ old('username') }}" required autocomplete="username" autofocus>

                                @error('username')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>




                        Role 
                        <div class="form-group row">
                            <label for="role_id" class="col-md-4 col-form-label text-md-right">{{ __('Role') }}</label>

                            <div class="col-md-6">
                                
                                <select name="role_id" class="form-control" @error('role_id') is-invalid @enderror" id="role_id" value="{{ old('role_id') }}" required autocomplete="role_id" autofocus>
                                    <option value="">select a role</option>
                                    <option value="2" {{ old('role_id') == 2 ? 'selected' : ''   }} >Landlord</option>
                                    <option value="3" {{ old('role_id') == 3 ? 'selected' : ''  }} >Renter</option>
                                </select>
                                
                                @error('role_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>


                        <div class="form-group row"> 
                            <label for="nid" class="col-md-4 col-form-label text-md-right">{{ __('Nid') }}</label>

                            <div class="col-md-6">
                                <input id="nid" type="text" class="form-control @error('nid') is-invalid @enderror" name="nid" value="{{ old('nid') }}" required autocomplete="nid" autofocus>

                                @error('nid')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row"> 
                            <label for="contact" class="col-md-4 col-form-label text-md-right">{{ __('Contact') }}</label>

                            <div class="col-md-6">
                                <input id="contact" type="text" class="form-control @error('contact') is-invalid @enderror" name="contact" value="{{ old('contact') }}" required autocomplete="contact" autofocus>

                                @error('contact')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>



                        <div class="form-group row">
                            <label for="email" class="col-md-4 col-form-label text-md-right">{{ __('E-Mail Address') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="password" class="col-md-4 col-form-label text-md-right">{{ __('Password') }}</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="password-confirm" class="col-md-4 col-form-label text-md-right">{{ __('Confirm Password') }}</label>

                            <div class="col-md-6">
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                            </div>
                        </div>

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Register') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div> --}}



<div class="container-fluid login-register">
    <div class="row">
      <div class="col-md-3 col-lg-3 col-sm-2 col-xs-2">
      
      </div>
      <div class="col-md-6 col-lg-6  col-sm-8 col-xs-8">
        <div class="card">
          <div class="card-header">
            
            <h3 style="color: white;"> <strong>Register</strong> </h3>
          </div>

          <div class="card-body">
            
             <form action="{{ route('register') }}" method="POST"> 
               @csrf

               @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                @endif



            <div class="input-group mb-3">
              <input type="text" class="form-control" placeholder="Full Name" name="name" value="{{ old('name') }}">
            </div>

            <div class="input-group mb-3">
                <input type="text" class="form-control" placeholder="Username" name="username" value="{{ old('username') }}">
            </div>


            <div class="input-group mb-3">
               <select name="role_id" class="form-control" required>
                        <option value="">select a role</option>
                        <option value="2" {{ old('role_id') == 2 ? 'selected' : ''   }} >Landlord</option>
                        <option value="3" {{ old('role_id') == 3 ? 'selected' : ''  }} >Renter</option>
                </select>
            </div>

            <div class="input-group mb-3">
                <input type="text" class="form-control" placeholder="National ID number" name="nid" value="{{ old('nid') }}">
            </div>

            <div class="input-group mb-3">
                <input type="text" class="form-control" placeholder="Contact Number" name="contact" value="{{ old('contact') }}">
            </div>

            <div class="input-group mb-3">
                <input type="email" class="form-control" placeholder="Email" name="email" value="{{ old('email') }}">
            </div>

            <div class="input-group mb-3">
                <input id="password" type="password" class="form-control" placeholder="Password" name="password">
            </div>


            <div class="input-group mb-3">
                <input id="password-confirm" type="password" placeholder="Confirm Password" class="form-control" name="password_confirmation" >

            </div>
            
<!-- ✅ Data Privacy Checkbox -->
<div class="form-check mt-3 mb-3 text-light">
  <input class="form-check-input" type="checkbox" id="privacy" name="privacy" required>
  <label class="form-check-label" for="privacy">
    I agree to the 
    <button type="button" class="btn btn-link text-info p-0 align-baseline" data-toggle="modal" data-target="#privacyModal">
        Data Privacy Act
    </button>.
  </label>
</div>

<!-- Modal -->
<div class="modal fade privacy-modal" id="privacyModal" tabindex="-1" role="dialog" aria-labelledby="privacyModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header border-0">
        <h5 class="modal-title" id="privacyModalLabel">Data Privacy Notice</h5>
        <button type="button" class="close text-light" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body privacy-content">
        <p class="text-muted">
            ApartMate collects and processes your personal information solely to
            provide the services you sign up for, fulfill legal obligations, and
            keep the platform secure. We only collect data that you voluntarily
            provide during registration or while using the application.
        </p>

        <h6 class="mt-4">What We Collect</h6>
        <ul>
            <li>Account information such as name, username, and email address</li>
            <li>Identity and contact details like national ID number and phone</li>
            <li>Usage information needed to keep your account secure</li>
        </ul>

        <h6 class="mt-4">How We Use Your Data</h6>
        <p class="text-muted">
            Your information is used for authentication, listing management, renter–landlord
            coordination, and legal compliance. It is never sold or shared with third parties
            without your consent, unless required by law.
        </p>

        <h6 class="mt-4">Your Rights</h6>
        <ul>
            <li>Access, update, or delete your information at any time</li>
            <li>Withdraw consent to processing (subject to legal requirements)</li>
            <li>Contact us for questions at <a href="mailto:support@apartmate.test">support@apartmate.test</a></li>
        </ul>

        <p class="mt-4 text-muted">
            By registering, you acknowledge that you have read and understood this notice and
            consent to the processing of your personal data in accordance with the Data Privacy Act of 2012.
        </p>
      </div>
      <div class="modal-footer border-0">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

            <button type="submit" class="btn btn-primary btn-block">Register</button>
        
          </form> 
          </div>
          
        </div>
      </div>
      <div class="col-md-3 col-lg-3  col-sm-2 col-xs-2">
        
      </div>
    </div>
  </div>
@endsection



@section('css')
<style>
    .card{
        background: black;
        background-color: rgba(0,0,0,.5);
        margin-top: 70px;
        margin-bottom: 70px;
    }
    .icon {
        font-size: 25px;
    }
    .privacy-modal .modal-content{
        background: rgba(0, 0, 0, 0.9);
        color: #fff;
    }
    .privacy-modal .privacy-content{
        max-height: 60vh;
        overflow-y: auto;
    }
    ul{
        list-style-type: none;
    }

</style>
@endsection
