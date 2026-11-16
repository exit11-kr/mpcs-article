<?php

namespace Mpcs\Article\Http\Requests;

use Mpcs\Core\Support\SvgSanitizer;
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

        // 설정(mpcsarticle.file.upload_rules)이 있는 앱만 확장자·크기 검증
        $uploadRules = config('mpcsarticle.file.upload_rules');
        $uploadFileRules = $uploadRules ? [...explode('|', $uploadRules), $fileNameRule] : [$fileNameRule];
        // SVG 정화를 제공하는 mpcs-core에서만 SVG는 정화할 수 있는 파일만 허용
        if ($uploadRules && class_exists(SvgSanitizer::class)) {
            $uploadFileRules[] = SvgSanitizer::rule();
        }

        $info = $this->getRequestInfo($params);
        if ($info->rules) {
            // 요청 파라미터로 규칙이 바뀌어도 HTML 태그 문자 차단·파일 검증은 유지 (GMDS #109)
            return array_merge($info->rules, [
                'upload_file' => $uploadFileRules,
            ]);
        }

        $rules = [
            'POST' => [
                'upload_file' => $uploadFileRules,
            ],
        ];

        return $rules[$this->method()] ?? [];
    }
}
