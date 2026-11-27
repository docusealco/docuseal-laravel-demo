<?php

use App\Models\Account;
use Carbon\CarbonInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\HtmlString;

function current_account(): ?Account
{
    $request = request();

    if (! $request->attributes->has('current_account')) {
        $id = $request->session()->get('account_id');

        $request->attributes->set('current_account', $id ? Account::find($id) : null);
    }

    return $request->attributes->get('current_account');
}

function svg_icon(string $name, string $class = ''): HtmlString
{
    return new HtmlString(view("icons.$name", ['class' => $class])->render());
}

// Query keys are sorted and null values dropped, as Rails url helpers do.
function path_with_query(string $path, array $params = []): string
{
    $params = array_filter($params, fn ($value) => $value !== null);

    ksort($params);

    return $params ? $path.'?'.http_build_query($params) : $path;
}

function redirect_back_or(string $fallback): RedirectResponse
{
    $referer = request()->headers->get('referer');

    if ($referer && parse_url($referer, PHP_URL_HOST) === request()->getHost()) {
        return redirect()->to($referer);
    }

    return redirect()->to($fallback);
}

function l_date(CarbonInterface $date, string $format): string
{
    return $date->format($format === 'long' ? 'F d, Y' : 'M d');
}

function to_sentence(iterable $items): string
{
    $items = collect($items)->values()->all();

    return match (count($items)) {
        0 => '',
        1 => (string) $items[0],
        2 => "$items[0] and $items[1]",
        default => implode(', ', array_slice($items, 0, -1)).', and '.end($items),
    };
}

function simple_format(?string $text): HtmlString
{
    $text = e(str_replace(["\r\n", "\r"], "\n", (string) $text));
    $paragraphs = preg_split('/\n\n+/', $text, -1, PREG_SPLIT_NO_EMPTY) ?: [''];

    $paragraphs = array_map(
        fn ($paragraph) => '<p>'.preg_replace('/([^\n]\n)(?=[^\n])/', '$1<br />', $paragraph).'</p>',
        $paragraphs
    );

    return new HtmlString(implode("\n\n", $paragraphs));
}
