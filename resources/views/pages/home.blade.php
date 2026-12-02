@extends('layouts.app')

@section('title', 'Proposaldesk')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Montreal</p>
        <h1>Proposaldesk</h1>
        <p>Proposaldesk drafts a proposal: the client, the offer, the price, and a sent flag.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Proposals</a>
        </div>
        <ul><li><strong>Client</strong> — stored on each Proposal Generator record.</li><li><strong>Offer</strong> — stored on each Proposal Generator record.</li><li><strong>Price</strong> — stored on each Proposal Generator record.</li><li><strong>Sent</strong> — stored on each Proposal Generator record.</li></ul>
    </div>
</section>
@endsection
