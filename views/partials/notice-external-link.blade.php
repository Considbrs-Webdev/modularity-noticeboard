{{--
    Link supplied by Sokigo Nova with a notice (externalUrl), shown below the content.
    The text is configured per Nova type in the integration settings.
--}}
<p class="c-notice-single__external-link u-margin__top--4">
    @link([
        'href' => $noticeExternalLink['url'],
        'target' => '_blank',
        'classList' => ['c-notice-single__external-link-anchor'],
    ])
        {{ $noticeExternalLink['label'] }}
        @icon(['icon' => 'open_in_new', 'size' => 'sm', 'classList' => ['u-margin__left--05']])
        @endicon
    @endlink
</p>
