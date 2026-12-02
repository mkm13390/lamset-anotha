<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>التحويل بين الحسابات</title>

    <style>
        body{
            font-family:Tahoma,Arial,sans-serif;
            background:#f5f5f5;
            margin:0;
            padding:20px;
            color:#222
        }

        .container{
            max-width:1000px;
            margin:auto
        }

        .topbar{
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:10px;
            flex-wrap:wrap;
            margin-bottom:20px
        }

        .card{
            background:#fff;
            border-radius:12px;
            padding:18px;
            margin-bottom:20px;
            box-shadow:0 2px 10px rgba(0,0,0,.06)
        }

        .back-btn,
        .submit-btn{
            background:#111;
            color:#fff;
            border:0;
            padding:10px 16px;
            border-radius:8px;
            text-decoration:none;
            cursor:pointer
        }

        .success{
            background:#e8f7ed;
            color:#176b32;
            padding:12px;
            border-radius:8px;
            margin-bottom:15px
        }

        .errors{
            background:#fdeaea;
            color:#9b1c1c;
            padding:12px;
            border-radius:8px;
            margin-bottom:15px
        }

        .grid{
            display:grid;
            grid-template-columns:repeat(2,minmax(0,1fr));
            gap:15px
        }

        .full{
            grid-column:1/-1
        }

        label{
            display:block;
            font-weight:bold;
            margin-bottom:6px
        }

        select,
        input,
        textarea{
            width:100%;
            box-sizing:border-box;
            padding:10px;
            border:1px solid #ccc;
            border-radius:8px;
            background:#fff
        }

        textarea{
            min-height:90px
        }

        .account-box{
            background:#fafafa;
            border:1px solid #e5e5e5;
            border-radius:10px;
            padding:12px;
            margin-top:8px
        }

        .muted{
            color:#777;
            font-size:13px
        }

        @media(max-width:768px){
            body{padding:10px}
            .grid{grid-template-columns:1fr}
            .full{grid-column:auto}
        }
    </style>
</head>

<body>
<div class="container">

    <div class="topbar">
        <h1>التحويل بين الحسابات</h1>

        <a
            href="{{ route('admin.finance.index') }}"
            class="back-btn"
        >
            الرجوع للحسابات والمالية
        </a>
    </div>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="errors">
            <strong>يرجى تصحيح التالي:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <h2>تحويل جديد</h2>

        <form
            method="POST"
            action="{{ route('admin.finance.transfers.store') }}"
        >
            @csrf

            <div class="grid">

                <div>
                    <label for="from_account_id">
                        من الحساب
                    </label>

                    <select
                        name="from_account_id"
                        id="from_account_id"
                        required
                    >
                        <option value="">
                            اختر الحساب المصدر
                        </option>

                        @foreach($accounts as $account)
                            <option
                                value="{{ $account->id }}"
                                data-balance="{{ $account->current_balance }}"
                                data-currency="{{ $account->currency }}"
                                @selected(
                                    old('from_account_id') == $account->id
                                )
                            >
                                {{ $account->name }}
                                |
                                {{ number_format((float)$account->current_balance, 3) }}
                                {{ $account->currency }}
                            </option>
                        @endforeach
                    </select>

                    <div
                        id="fromAccountInfo"
                        class="account-box muted"
                    >
                        اختر الحساب لعرض الرصيد.
                    </div>
                </div>

                <div>
                    <label for="to_account_id">
                        إلى الحساب
                    </label>

                    <select
                        name="to_account_id"
                        id="to_account_id"
                        required
                    >
                        <option value="">
                            اختر الحساب المستلم
                        </option>

                        @foreach($accounts as $account)
                            <option
                                value="{{ $account->id }}"
                                data-balance="{{ $account->current_balance }}"
                                data-currency="{{ $account->currency }}"
                                @selected(
                                    old('to_account_id') == $account->id
                                )
                            >
                                {{ $account->name }}
                                |
                                {{ number_format((float)$account->current_balance, 3) }}
                                {{ $account->currency }}
                            </option>
                        @endforeach
                    </select>

                    <div
                        id="toAccountInfo"
                        class="account-box muted"
                    >
                        اختر الحساب لعرض الرصيد.
                    </div>
                </div>

                <div>
                    <label for="amount">
                        المبلغ
                    </label>

                    <input
                        type="number"
                        name="amount"
                        id="amount"
                        min="0.001"
                        step="0.001"
                        value="{{ old('amount') }}"
                        required
                    >
                </div>

                <div>
                    <label for="transaction_date">
                        تاريخ التحويل
                    </label>

                    <input
                        type="date"
                        name="transaction_date"
                        id="transaction_date"
                        value="{{ old('transaction_date', now()->format('Y-m-d')) }}"
                        required
                    >
                </div>

                <div class="full">
                    <label for="reference">
                        المرجع
                    </label>

                    <input
                        type="text"
                        name="reference"
                        id="reference"
                        value="{{ old('reference') }}"
                        placeholder="اختياري، مثال: تحويل داخلي"
                    >
                </div>

                <div class="full">
                    <label for="notes">
                        ملاحظات
                    </label>

                    <textarea
                        name="notes"
                        id="notes"
                        placeholder="ملاحظات إضافية"
                    >{{ old('notes') }}</textarea>
                </div>

                <div class="full">
                    <button
                        type="submit"
                        class="submit-btn"
                        onclick="return confirm('تأكيد تنفيذ التحويل؟')"
                    >
                        تنفيذ التحويل
                    </button>
                </div>

            </div>
        </form>
    </div>

</div>

<script>
function updateInfo(selectId, boxId) {
    const select = document.getElementById(selectId);
    const box = document.getElementById(boxId);

    if (!select || !box) return;

    const option = select.options[select.selectedIndex];

    if (!option || !option.value) {
        box.textContent = 'اختر الحساب لعرض الرصيد.';
        return;
    }

    const balance = option.dataset.balance || '0';
    const currency = option.dataset.currency || '';

    box.textContent =
        'الرصيد الحالي: ' +
        Number(balance).toFixed(3) +
        ' ' +
        currency;
}

document
    .getElementById('from_account_id')
    ?.addEventListener('change', function () {
        updateInfo('from_account_id', 'fromAccountInfo');
    });

document
    .getElementById('to_account_id')
    ?.addEventListener('change', function () {
        updateInfo('to_account_id', 'toAccountInfo');
    });

updateInfo('from_account_id', 'fromAccountInfo');
updateInfo('to_account_id', 'toAccountInfo');
</script>

</body>
</html>
