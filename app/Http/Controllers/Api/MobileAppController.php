<?php

namespace App\Http\Controllers\Api;

use App\Models\Page;
use App\Support\MobileStore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MobileAppController
{
    private function own(string $table)
    {
        return DB::table($table)->where('theme', MobileStore::theme())->where('user_id', auth()->id());
    }

    public function config(Request $request)
    {
        $input = $request->validate(['platform' => 'required|in:android,ios', 'version' => ['required', 'string', 'max:30', 'regex:/^\d+\.\d+\.\d+$/']]);
        $config = MobileStore::config();
        $min = $config[$input['platform'].'_min'];

        return ['success' => true, 'data' => ['minimum_version' => $min, 'force_update' => version_compare($input['version'], $min, '<'), 'update_url' => $config[$input['platform'].'_url'], 'pickup_enabled' => (bool) $config['pickup_address'], 'support_email' => $config['support_email'], 'support_phone' => $config['support_phone'], 'currency' => 'INR']];
    }

    public function pages()
    {
        return ['success' => true, 'data' => Page::active()->get(['title', 'slug'])];
    }

    public function page(string $slug)
    {
        return ['success' => true, 'data' => Page::active()->where('slug', $slug)->firstOrFail(['title', 'slug', 'content'])];
    }

    public function faqs()
    {
        $faqs = MobileStore::settings()['faqs'];
        if (! $faqs) {
            $page = Page::active()->whereIn('slug', ['faq', 'faqs'])->orderBy('slug')->first();
            if ($page && filled($page->content)) {
                $text = static fn (string $html) => trim(html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                // Store CMS entries use a bold question followed by its answer in the same paragraph.
                preg_match_all('~<p\b[^>]*>\s*<strong\b[^>]*>(.*?)</strong>(.*?)</p>~is', $page->content, $matches, PREG_SET_ORDER);
                foreach ($matches as $match) {
                    $question = $text($match[1]);
                    $answer = $text($match[2]);
                    if ($question !== '' && $answer !== '') {
                        $faqs[] = compact('question', 'answer');
                    }
                }
                if (! $faqs && filled($text($page->content))) {
                    $faqs[] = ['question' => $page->title, 'answer' => $text($page->content)];
                }
            }
        }

        return ['success' => true, 'data' => $faqs];
    }

    public function support()
    {
        return ['success' => true, 'data' => array_intersect_key(MobileStore::config(), array_flip(['support_email', 'support_phone']))];
    }

    public function tickets()
    {
        return ['success' => true, 'data' => $this->own('support_tickets')->latest('id')->paginate(20)];
    }

    public function ticket(Request $request)
    {
        $data = $request->validate(['title' => 'required|string|max:150', 'message' => 'required|string|max:2000']);
        $id = DB::table('support_tickets')->insertGetId($data + ['user_id' => auth()->id(), 'theme' => MobileStore::theme(), 'created_at' => now(), 'updated_at' => now()]);

        return ['success' => true, 'data' => ['id' => $id]];
    }

    public function device(Request $request)
    {
        $data = $request->validate(['token' => 'required|string|min:20|max:4096', 'platform' => 'required|in:android,ios,web']);
        DB::table('mobile_devices')->upsert([['token_hash' => hash('sha256', $data['token']), 'token' => encrypt($data['token']), 'platform' => $data['platform'], 'user_id' => auth()->id(), 'theme' => MobileStore::theme(), 'created_at' => now(), 'updated_at' => now()]], ['token_hash'], ['user_id', 'theme', 'token', 'platform', 'updated_at']);

        return ['success' => true];
    }

    public function removeDevice(Request $request)
    {
        $data = $request->validate(['token' => 'required|string|max:4096']);
        $this->own('mobile_devices')->where('token_hash', hash('sha256', $data['token']))->delete();

        return ['success' => true];
    }

    public function notices()
    {
        return ['success' => true, 'unread' => $this->own('mobile_notices')->whereNull('read_at')->count(), 'data' => $this->own('mobile_notices')->latest('id')->paginate(20)];
    }

    public function read(int $id)
    {
        $q = $this->own('mobile_notices')->where('id', $id);
        if (! $q->exists()) {
            abort(404);
        }
        $q->whereNull('read_at')->update(['read_at' => now(), 'updated_at' => now()]);

        return ['success' => true];
    }
}
