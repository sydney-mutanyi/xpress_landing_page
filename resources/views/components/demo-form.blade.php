@props([
    'name' => null,
    'company' => null,
    'email' => null,
    'phone' => null,
    'subscribers' => null,
    'message' => null,
    'source' => 'website',
    'id' => 'demo-form',
])

@php
    $whatsapp = preg_replace('/\D+/', '', (string) config('site.whatsapp'));

    // Copied out of $message: Blade's @error directive reuses/unset($message),
    // which would otherwise wipe this component prop and break the textarea.
    $messageValue = $message ?? null;
@endphp

<form id="{{ $id }}" method="POST" action="{{ route('demo-request.store') }}" data-demo-form class="space-y-4">
    @csrf
    <input type="hidden" name="source" value="{{ old('source', $source) }}">

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="{{ $id }}-name" class="form-label">Full name</label>
            <input
                id="{{ $id }}-name"
                name="name"
                type="text"
                required
                maxlength="120"
                autocomplete="name"
                value="{{ old('name', $name) }}"
                @class(['form-input', 'is-invalid' => $errors->has('name')])
                aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"
                @if ($errors->has('name')) aria-describedby="{{ $id }}-name-error" @endif
                placeholder="Your name"
            >
            @error('name')
                <p class="form-error" id="{{ $id }}-name-error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="{{ $id }}-company" class="form-label">Company</label>
            <input
                id="{{ $id }}-company"
                name="company"
                type="text"
                required
                maxlength="160"
                autocomplete="organization"
                value="{{ old('company', $company) }}"
                @class(['form-input', 'is-invalid' => $errors->has('company')])
                aria-invalid="{{ $errors->has('company') ? 'true' : 'false' }}"
                @if ($errors->has('company')) aria-describedby="{{ $id }}-company-error" @endif
                placeholder="ISP or business name"
            >
            @error('company')
                <p class="form-error" id="{{ $id }}-company-error">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="{{ $id }}-email" class="form-label">Work email</label>
            <input
                id="{{ $id }}-email"
                name="email"
                type="email"
                required
                maxlength="190"
                autocomplete="email"
                value="{{ old('email', $email) }}"
                @class(['form-input', 'is-invalid' => $errors->has('email')])
                aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                @if ($errors->has('email')) aria-describedby="{{ $id }}-email-error" @endif
                placeholder="you@company.com"
            >
            @error('email')
                <p class="form-error" id="{{ $id }}-email-error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="{{ $id }}-phone" class="form-label">Phone <span class="font-normal normal-case tracking-normal text-zinc-500">(optional)</span></label>
            <input
                id="{{ $id }}-phone"
                name="phone"
                type="tel"
                maxlength="40"
                autocomplete="tel"
                value="{{ old('phone', $phone) }}"
                @class(['form-input', 'is-invalid' => $errors->has('phone')])
                aria-invalid="{{ $errors->has('phone') ? 'true' : 'false' }}"
                @if ($errors->has('phone')) aria-describedby="{{ $id }}-phone-error" @endif
                placeholder="+254 700 000 000"
            >
            @error('phone')
                <p class="form-error" id="{{ $id }}-phone-error">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="{{ $id }}-subscribers" class="form-label">Subscribers</label>
        <select
            id="{{ $id }}-subscribers"
            name="subscribers"
            @class(['form-input', 'is-invalid' => $errors->has('subscribers')])
            aria-invalid="{{ $errors->has('subscribers') ? 'true' : 'false' }}"
            @if ($errors->has('subscribers')) aria-describedby="{{ $id }}-subscribers-error" @endif
        >
            <option value="">Select a range</option>
            @foreach (['Under 500', '500 – 2,000', '2,001 – 10,000', '10,000+', 'Not sure yet'] as $range)
                <option value="{{ $range }}" @selected(old('subscribers', $subscribers) === $range)>{{ $range }}</option>
            @endforeach
        </select>
        @error('subscribers')
            <p class="form-error" id="{{ $id }}-subscribers-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="{{ $id }}-message" class="form-label">What would you like to see? <span class="font-normal normal-case tracking-normal text-zinc-500">(optional)</span></label>
        <textarea
            id="{{ $id }}-message"
            name="message"
            rows="3"
            maxlength="2000"
            @class(['form-input resize-none', 'is-invalid' => $errors->has('message')])
            aria-invalid="{{ $errors->has('message') ? 'true' : 'false' }}"
            @if ($errors->has('message')) aria-describedby="{{ $id }}-message-error" @endif
            placeholder="Tell us about your network, billing cycle or the modules you need."
        >{{ old('message', $messageValue) }}</textarea>
        @error('message')
            <p class="form-error" id="{{ $id }}-message-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="sr-only" aria-hidden="true">
        <label for="{{ $id }}-website">Website</label>
        <input id="{{ $id }}-website" name="website" type="text" tabindex="-1" autocomplete="off">
    </div>

    <button type="submit" class="btn btn-primary w-full" data-submit-button>
        <span data-submit-label>Request a demo</span>
        <x-icon name="arrow-right" class="h-4 w-4" />
    </button>

    <p class="text-center text-xs leading-relaxed text-zinc-500">
        We use these details only to respond to your enquiry.
        <a href="{{ route('privacy') }}" class="font-semibold text-brand-700 hover:underline">Privacy policy</a>.
        @if ($whatsapp !== '')
            Prefer to chat? <a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener" class="font-semibold text-brand-700 hover:underline">Message us on WhatsApp</a>.
        @endif
    </p>
</form>
