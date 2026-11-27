@props([
    'items',
    'titleField' => 'title',
    'linkRoute' => 'user.news.news_info', // デフォルトルート
    'paramName' => 'announcement', // デフォルトのルートパラメータ名
    'isNews' => false,
    'isAgenda' => false,
])

<div class="content-list">
    <table>
        @foreach ($items as $item)
            @php
                // 日付
                $date = optional($item->updated_at)->format('Y-m-d H:i') ?? '';

                // タイトル
                $title = $item->{$titleField} ?? '未設定';

                // ルートパラメータを自動判定
                if ($item instanceof \App\Models\JobOffer) {
                    $paramKey = 'jobOffer';
                } elseif ($item instanceof \App\Models\Agenda) {
                    $paramKey = 'agenda';
                } else {
                    $paramKey = $paramName;
                }

                // リンク生成
                $link = route($linkRoute, [$paramKey => $item->id]);
            @endphp

            <tr>
                @if (request()->is('user/top'))
                    {{-- トップページから呼ばれた時の表示 --}}
                    <td class="no">{{ $loop->iteration }}</td>
                @else
                    {{-- それ以外のページから呼ばれた時の表示 --}}
                    <td class="no">{{ ($items->currentPage() - 1) * $items->perPage() + $loop->iteration }}</td>
                @endif

                <td class="date">{{ $date }}</td>

                {{-- ニュースのみカテゴリ表示 --}}
                @if ($isNews)
                    @php
                        $courseName = !empty($item->course?->course_name) ? '本講座' : '全体';
                        $categorySlug = $item->type?->slug ?? 'default';
                    @endphp
                    <td class="category">
                        <span
                            class="category-{{ $categorySlug }} {{ $courseName === '本講座' ? 'course-hon' : 'course-all' }}">
                            {{ $courseName }}
                        </span>
                        <span class="category-{{ $categorySlug }} cat }}">
                            {{ $item->type->type_name }}
                        </span>
                    </td>
                    {{-- <td class="category">
                        <p class="category-{{ $categorySlug }} cat }}">
                            {{ $item->type->type_name }}
                        </p>
                    </td> --}}
                @elseif($isAgenda)
                    {{-- agendas list --}}
                    <td class="category">
                        <span class="agenda_cat">
                            {{ $item->category?->name }}
                        </span>
                    </td>
                @endif

                <td class="title">
                    <a href="{{ $link }}">
                        {{ $title }}
                    </a>
                </td>
            </tr>
        @endforeach
    </table>
</div>
