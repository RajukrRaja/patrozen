<section class="crm-verification">
    <div><h2>Verify your email to view invoices</h2><p>Your billing documents are protected until you verify your email address.</p></div>
    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button class="ws-btn" type="submit">Send verification email</button>
    </form>
</section>
