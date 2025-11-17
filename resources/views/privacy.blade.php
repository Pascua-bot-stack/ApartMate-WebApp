@extends('layouts.frontend.app')

@section('title', 'Data Privacy')

@section('content')
<section class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-5">
                        <h1 class="h3 mb-4">Data Privacy Notice</h1>
                        <p class="text-muted">
                            ApartMate collects and processes your personal information solely to
                            provide the services you sign up for, fulfill legal obligations, and
                            keep the platform secure. We only collect data that you voluntarily
                            provide during registration or while using the application.
                        </p>

                        <h2 class="h5 mt-4">What We Collect</h2>
                        <ul>
                            <li>Account information such as name, username, and email address</li>
                            <li>Identity and contact details like national ID number and phone</li>
                            <li>Usage information needed to keep your account secure</li>
                        </ul>

                        <h2 class="h5 mt-4">How We Use Your Data</h2>
                        <p class="text-muted mb-3">
                            Your information is used for authentication, listing management, renter–landlord
                            coordination, and legal compliance. It is never sold or shared with third parties
                            without your consent, unless required by law.
                        </p>

                        <h2 class="h5 mt-4">Your Rights</h2>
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
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

