@extends('layouts.app')

@section('title', 'Disclaimer — DhiHired')
@section('meta_description', 'General informational disclaimer for career, hiring, and compensation content on DhiHired.')

@section('content')
<div class="container">
    <div class="page-card prose">
        <h1>Disclaimer</h1>
        <div class="page-updated">Last Updated: {{ date('F j, Y') }}</div>

        <p>
            The articles, templates, interview frameworks, and compensation guides published on <strong>DhiHired</strong> (<code>https://dhihired.com</code>) are provided strictly for general informational and educational purposes.
        </p>

        <h2>Not Legal, HR Compliance, or Financial Advice</h2>
        <p>
            Employment laws, equal-opportunity regulations, tax rules, and contract requirements vary significantly by country, state, and industry. Nothing on DhiHired constitutes legal, HR compliance, or financial advice. Employers and candidates should consult qualified legal or human-resources professionals regarding specific employment decisions or contracts.
        </p>

        <h2>No Guarantee of Employment or Hiring Outcomes</h2>
        <p>
            Following our resume, interview, or hiring playbook recommendations does not guarantee job offers, salary outcomes, or candidate performance. All career and hiring decisions remain the sole responsibility of the reader.
        </p>
    </div>
</div>
@endsection
