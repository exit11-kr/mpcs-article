<?php

return [

    // 공개된 API 사용 여부
    'enable_open_api' => env('ARTICLE_OPEN_API_ENABLE', false),

    'category_max_depth' => env('ARTICLE_CATEGORY_MAX_DEPTH', 4),

    // 썸네일 사용여부
    'use_thumbnail' =>  env('ARTICLE_USE_THUMBNAIL', false),
    'thumbnail' => [
        'width' => 512,
        'height' => 512,
    ],

    // 태그 사용여부
    'use_tag' =>  env('ARTICLE_USE_TAG', false),

    // 첨부파일 업로드 검증·다운로드 (미설정 시 기존 동작)
    'file' => [
        // 업로드 검증 규칙(예: 'mimes:pdf,jpg|max:51200'), 지정 시 저장 확장자·MIME도 서버 판별 기준
        'upload_rules' => null,
        // true: 첨부 URL(file_url)을 다운로드 라우트로 제공
        'use_download_route' => false,
    ],

    // 관리자 콘솔 페이지 갯수
    'per_page' => 15,
];
