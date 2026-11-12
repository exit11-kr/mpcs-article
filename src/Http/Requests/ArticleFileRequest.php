<?php

namespace Mpcs\Article\Http\Requests;

use Mpcs\Core\Traits\RequestTrait;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;

class ArticleFileRequest extends FormRequest
{
    use RequestTrait;

    public function rules($params = null)
    {
        // 원본 파일명 HTML 태그 문자 입력 차단, 파일 필드라 not_regex 대신 파일명 직접 검사 (GMDS #109)
        $fileNameRule = function ($attribute, $value, $fail) {
            if ($value instanceof UploadedFile && preg_match('/[<>]/', $value->getClientOriginalName())) {
                $fail('validation.not_regex')->translate();
            }
        };

        $info = $this->getRequestInfo($params);
        if ($info->rules) {
            // 요청 파라미터로 규칙이 바뀌어도 HTML 태그 문자 차단은 유지 (GMDS #109)
            return array_merge($info->rules, [
                'upload_file' => [$fileNameRule],
            ]);
        }

        $rules = [
            'POST' => [
                'upload_file' => [$fileNameRule],
            ],
        ];

        return $rules[$this->method()] ?? [];
    }
}
