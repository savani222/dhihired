@extends('layouts.app')

@section('title', 'Contact Us — DhiHired')
@section('meta_description', 'Contact the DhiHired editorial team for feedback, corrections, press, or partnership inquiries.')

@section('content')
<div class="container">
    <div class="page-card">
        <h1>Contact Us</h1>
        <div class="page-updated">We welcome reader questions, editorial feedback, and partnership inquiries.</div>

        @if(session('contact_success'))
            <div class="alert alert-success">{{ session('contact_success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <ul style="margin: 0; padding-left: 18px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('pages.contact.submit') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required>
            </div>

            <div class="form-group">
                <label for="subject">Subject</label>
                <input type="text" id="subject" name="subject" class="form-control" value="{{ old('subject') }}" required>
            </div>

            <div class="form-group">
                <label for="message">Message</label>
                <textarea id="message" name="message" rows="5" class="form-control" required>{{ old('message') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Send Message</button>
        </form>

        <hr style="margin: 32px 0; border: none; border-top: 1px solid var(--border);">

        <div class="prose">
            <h2>Direct Contact Channels</h2>
            <ul>
                <li><strong>General &amp; Partnerships:</strong> <a href="mailto:{{ config('dhihired.contact_email') }}">{{ config('dhihired.contact_email') }}</a></li>
                <li><strong>Editorial Corrections:</strong> <a href="mailto:{{ config('dhihired.editorial_email') }}">{{ config('dhihired.editorial_email') }}</a></li>
                <li><strong>Privacy &amp; Data Requests:</strong> <a href="mailto:{{ config('dhihired.privacy_email') }}">{{ config('dhihired.privacy_email') }}</a></li>
            </ul>
        </div>
    </div>
</div>
@endsection
