<?php

namespace Mpcs\Article\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Mpcs\Core\Traits\RequestTrait;

class ArticleRequest extends FormRequest
{
    use RequestTrait;

    public function rules($params = null)
    {
        // 태그 HTML 태그 문자 입력 차단, 배열·쉼표 구분 문자열 모두 받으므로 값 전체를 직접 검사 (GMDS #103)
        $tagListRule = function ($attribute, $value, $fail) {
            $values = is_array($value) ? $value : [$value];
            foreach ($values as $tag) {
                if ((is_string($tag) || is_numeric($tag)) && preg_match('/[<>]/', (string) $tag)) {
                    $fail('validation.not_regex')->translate();
                    return;
                }
            }
        };

        $info = $this->getRequestInfo($params);
        if ($info->rules) {
            // 요청 파라미터로 규칙이 바뀌어도 HTML 태그 문자 차단은 유지
            return array_merge($info->rules, [
                'title' => 'not_regex:/[<>]/',
                'summary' => 'nullable|string|not_regex:/[<>]/',
                'tag_list' => ['nullable', $tagListRule],
            ]);
        }

        $rules = [
            'POST' => [
                'article_category_id' => 'required',
                'released_at' => 'required',
                'title' => 'required|max:100|not_regex:/[<>]/',
                'summary' => 'nullable|string|not_regex:/[<>]/',
                'tag_list' => ['nullable', $tagListRule],
            ],
            'PUT' => [
                'article_category_id' => 'sometimes|required',
                'released_at' => 'sometimes|required',
                'title' => 'sometimes|required|max:100|not_regex:/[<>]/',
                'summary' => 'nullable|string|not_regex:/[<>]/',
                'tag_list' => ['nullable', $tagListRule],
            ],
        ];

        return $rules[$this->method() === 'PATCH' ? 'PUT' : $this->method()] ?? [];
    }
}
