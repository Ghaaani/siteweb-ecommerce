@extends('client.layouts.app')

@section('title', 'Contact')
@section('meta', 'Questions about an order or a product? Send a message to the Imagin Creative demo store.')

@section('content')


        <!-- Start page content -->
        <section id="page-content" class="page-wrapper section">

            @php
                $info = $contact->first();
                $phoneHref = $info ? preg_replace('/[^0-9+]/', '', $info->number) : null;
            @endphp
            <div class="container">
                <div class="section-title text-start mb-30">
                    <h1>Contact</h1>
                    <p class="section-sub">Questions about an order or a product? Write to us and we will answer by email.</p>
                </div>
                <div class="ecom-contact-grid">
                    <ul class="ecom-contact-list">
                        @if($info)
                            <li><i class="zmdi zmdi-pin" aria-hidden="true"></i><span>{{ $info->adresse }}</span></li>
                            <li><i class="zmdi zmdi-phone" aria-hidden="true"></i><a href="tel:{{ $phoneHref }}">{{ $info->number }}</a></li>
                            <li><i class="zmdi zmdi-email" aria-hidden="true"></i><a href="mailto:{{ $info->email }}">{{ $info->email }}</a></li>
                        @else
                            <li>Contact details have not been added yet. Use the form and we will reply by email.</li>
                        @endif
                    </ul>
                    <div class="ecom-map">
                        <iframe title="Imagin Creative on Google Maps" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3305.958757822714!2d-5.001345625449448!3d34.04492901811847!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xd9f8bea1f782563%3A0x813ed7905fe029f!2sImag&#39;in%20Creative%20%3A%20Agence%20Web%2C%20Publicit%C3%A9%20et%20Communication!5e0!3m2!1sen!2sma!4v1709370524897!5m2!1sen!2sma" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                    </div>
                </div>
            </div>

            <!-- MESSAGE BOX SECTION START -->
            <div class="message-box-section mb-80">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="message-box box-shadow white-bg">
                                <form id="contact-form" method="POST" action="{{ route('contact.store') }}" novalidate>
                                    @csrf
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <h2 class="ecom-form-title">Send a message</h2>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="ecom-field">
                                                <label for="con-name">Your name</label>
                                                <input type="text" id="con-name" name="con_name" required spellcheck="false" autocomplete="name" placeholder="Alex Morgan">
                                                <p class="ecom-field-error" id="con-name-error" hidden>Tell us who is asking.</p>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="ecom-field">
                                                <label for="con-email">Email address</label>
                                                <input type="email" id="con-email" name="con_email" required spellcheck="false" autocomplete="email" inputmode="email" placeholder="you@example.com">
                                                <p class="ecom-field-error" id="con-email-error" hidden>We need your email to reply — check the format, e.g. you@example.com.</p>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="ecom-field">
                                                <label for="con-subject">Subject <span class="ecom-optional">(optional)</span></label>
                                                <input type="text" id="con-subject" name="con_subject" placeholder="Order #123 question">
                                                <p class="ecom-field-error" id="con-subject-error" hidden></p>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="ecom-field">
                                                <label for="con-phone">Phone <span class="ecom-optional">(optional)</span></label>
                                                <input type="tel" id="con-phone" name="con_phone" autocomplete="tel" inputmode="tel" spellcheck="false" placeholder="+212 6 00 00 00 00">
                                                <p class="ecom-field-error" id="con-phone-error" hidden></p>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="ecom-field">
                                                <label for="con-message">Message</label>
                                                <textarea class="custom-textarea" id="con-message" name="con_message" required
                                                    placeholder="How can we help?"></textarea>
                                                <p class="ecom-field-error" id="con-message-error" hidden>Give us a few words so we can help.</p>
                                            </div>
                                            <button class="ecom-cta mt-20" type="submit">Send message</button>
                                        </div>
                                    </div>
                                    <p class="form-message mt-20" role="status" aria-live="polite">@if (session('success')) {{ session('success') }} @endif</p>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- MESSAGE BOX SECTION END -->
        </section>
        <!-- End page content -->

<script>
    document.addEventListener('DOMContentLoaded', function () {
        $('#contact-form').on('submit', function (e) {
            e.preventDefault();
            var form = $(this);
            var required = [
                { id: 'con-name', ok: function (v) { return v !== ''; } },
                { id: 'con-email', ok: function (v) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v); } },
                { id: 'con-message', ok: function (v) { return v !== ''; } }
            ];
            var firstInvalid = null;

            required.forEach(function (field) {
                var value = ($('#' + field.id).val() || '').trim();
                var valid = field.ok(value);
                $('#' + field.id).attr('aria-invalid', valid ? 'false' : 'true');
                $('#' + field.id + '-error').prop('hidden', valid);
                if (!valid && !firstInvalid) { firstInvalid = document.getElementById(field.id); }
            });

            var message = $('.form-message', form);
            if (firstInvalid) {
                firstInvalid.focus();
                message.text('Fill in the highlighted fields and send again.').css('color', 'var(--ecom-danger)');
                return;
            }

            var button = $('button[type="submit"]', form);
            button.prop('disabled', true);

            $.ajax({
                url: form.attr('action'),
                type: 'POST',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                data: form.serialize(),
                success: function (response) {
                    message.text(response.message || 'Thanks — your message reached us.').css('color', 'var(--ecom-success)');
                    $('#con-name, #con-email, #con-subject, #con-phone, #con-message').val('');
                },
                error: function (xhr) {
                    var text = 'Could not send your message right now — please try again.';
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        var errors = xhr.responseJSON.errors;
                        var map = { con_name: 'con-name', con_email: 'con-email', con_message: 'con-message' };
                        var first = null;
                        Object.keys(map).forEach(function (key) {
                            if (errors[key]) {
                                $('#' + map[key]).attr('aria-invalid', 'true');
                                $('#' + map[key] + '-error').text(errors[key][0]).prop('hidden', false);
                                first = first || document.getElementById(map[key]);
                            }
                        });
                        if (first) { first.focus(); }
                        text = 'Fill in the highlighted fields and send again.';
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        text = xhr.responseJSON.message;
                    }
                    message.text(text).css('color', 'var(--ecom-danger)');
                },
                complete: function () { button.prop('disabled', false); }
            });
        });
    });
</script>


@endsection
