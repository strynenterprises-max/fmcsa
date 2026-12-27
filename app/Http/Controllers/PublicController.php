<?php

namespace App\Http\Controllers;

use App\Models\BillingSetting;
use App\Services\Billing\Money;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        $billingSetting = BillingSetting::current();
        $rate = Money::formatDecimal(Money::toMicro($billingSetting->standard_collection_rate), 2);

        return view('public.home', compact('billingSetting', 'rate'));
    }

    public function features(): View
    {
        return view('public.features');
    }

    public function pricing(): View
    {
        $billingSetting = BillingSetting::current();
        $rate = Money::formatDecimal(Money::toMicro($billingSetting->standard_collection_rate), 2);
        $rateMicro = Money::toMicro($billingSetting->standard_collection_rate);

        $examples = collect([100, 500, 1000, 5000, 10000, 25000])->map(fn (int $count) => [
            'collections' => $count,
            'estimate' => Money::formatDecimal($count * $rateMicro, 2),
        ]);

        return view('public.pricing', compact('billingSetting', 'rate', 'examples'));
    }

    public function about(): View
    {
        return view('public.about');
    }

    public function contact(): View
    {
        return view('public.contact');
    }

    public function terms(): View
    {
        return view('public.terms');
    }

    public function privacy(): View
    {
        return view('public.privacy');
    }
}
