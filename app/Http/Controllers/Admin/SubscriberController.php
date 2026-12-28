<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SubscriberController extends Controller
{
    public function index()
    {
        return view('admin.subscribers.index', [
            'subscribers' => NewsletterSubscriber::latest()->paginate(30),
            'total' => NewsletterSubscriber::count(),
        ]);
    }

    public function export(): StreamedResponse
    {
        $rows = NewsletterSubscriber::orderBy('id')->get(['email', 'created_at']);

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['email', 'created_at']);
            foreach ($rows as $row) {
                fputcsv($out, [$row->email, optional($row->created_at)->format('Y-m-d H:i')]);
            }
            fclose($out);
        }, 'termeh-newsletter.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function destroy(NewsletterSubscriber $subscriber)
    {
        $subscriber->delete();

        return redirect()->route('admin.subscribers.index')->with('status', 'عضو خبرنامه حذف شد.');
    }
}
