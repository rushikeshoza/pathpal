<section id="conversation-stage" class="conversation-stage">
    <div id="conversation-empty-state" class="conversation-stage__empty" @if($selectedConversationId) hidden @endif>
        <div class="conversation-stage__empty-top">
          <div class="home__search-wrap">
            <span class="home__search-label" aria-hidden="true"><i class="icon-Search"></i></span>
            <input type="search" class="home__search" placeholder="Search" aria-label="Search">
          </div>
          <div class="home__workshops-heading">
            <h1 class="home__greeting-title">Conversations</h1>
            <div class="home__workshops-heading-content">
              <p class="home__greeting-subtitle">Find your community. Start with a simple hello.</p>
            </div>
          </div>
        </div>
        <div class="conversation-stage__empty-inner">
            <article class="card card--type-5">
            <h2 class="conversation-stage__empty-title card__title">{{ $emptyState['title'] ?? 'Conversations' }}</h2>
            <p class="conversation-stage__empty-text card__subtitle">
                {{ $emptyState['message'] ?? 'Select a connection from the sidebar to start chatting.' }}
            </p>
            @if(! empty($emptyState['buttonUrl']) && ! empty($emptyState['buttonText']))
                <a
                    href="{{ $emptyState['buttonUrl'] }}"
                    class="conversation-stage__empty-action btn btn--secondary card__cta"
                >
                    {{ $emptyState['buttonText'] }}
                </a>
            @endif
            </article>
        </div>
    </div>

    <div id="conversation-chat-panel" class="conversation-stage__panel" @if(! $selectedConversationId) hidden @endif>
        <header class="conversation-stage__header">
            <div id="conversation-chat-header" class="conversation-stage__header-user">
                @if($selectedConversation)
                    <span class="conversation-stage__header-back"><i class="icon-back-arrow"></i></span>
                @endif
                @if($selectedConversation && $selectedConversation['avatar_url'])
                    <img src="{{ $selectedConversation['avatar_url'] }}"
                         alt="{{ $selectedConversation['name'] }}"
                         class="conversation-stage__avatar-image">
                @elseif($selectedConversation)
                    <span class="conversation-stage__avatar">{{ $selectedConversation['initials'] }}</span>
                @endif

                @if($selectedConversation)
                    <h1 class="conversation-stage__name">{{ $selectedConversation['name'] }}</h1>
                @endif
            </div>

            <div class="conversation-stage__actions">
                <button type="button"
                        id="conversation-actions-toggle"
                        class="conversation-stage__actions-toggle"
                        aria-label="Open user actions"
                        aria-expanded="false">
                    <i class="icon-Report"></i>
                </button>

                <div id="conversation-actions-menu"
                     class="conversation-stage__actions-menu"
                     hidden>
                    <p class="conversation-stage__actions-title">User Actions</p>
                    <button type="button"
                            class="conversation-stage__actions-item"
                            data-conversation-confirm-trigger="block">
                        Block
                    </button>
                    <button type="button"
                            class="conversation-stage__actions-item"
                            data-conversation-confirm-trigger="unmatch">
                        Unmatch
                    </button>
                    <button type="button"
                            class="conversation-stage__actions-item"
                            data-conversation-report-trigger>
                        Block &amp; Report
                    </button>
                </div>
            </div>
        </header>

        <div id="conversation-message-list" class="conversation-stage__messages">
            @foreach($messages as $message)
                <div class="conversation-message {{ $message['is_mine'] ? 'conversation-message--mine' : '' }}">
                    <div class="conversation-message__datetime">
                        @if(($message['date_label'] ?? '') !== '')
                            <span class="conversation-stage__date">{{ $message['date_label'] }}</span>
                        @endif
                        <span class="conversation-message__time">{{ $message['time_label'] }}</span>
                    </div>
                    <div class="conversation-message__bubble">
                        @if($message['body'] !== '')
                            <div class="no-image">{{ $message['body'] }}</div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="conversation-stage__composer">
            <div id="conversation-status" class="conversation-stage__status" role="status" aria-live="polite"></div>
            <div id="conversation-attachment-preview" class="conversation-stage__attachment-preview" hidden>
                <div class="conversation-stage__attachment-card">
                    <img id="conversation-attachment-preview-image"
                         class="conversation-stage__attachment-image"
                         alt="Selected image preview">
                    <button type="button"
                            id="conversation-attachment-remove"
                            class="conversation-stage__attachment-remove"
                            aria-label="Remove selected image">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <p id="conversation-attachment-name" class="conversation-stage__attachment-name"></p>
            </div>
            <form id="conversation-form" class="conversation-stage__form">
                <button type="button"
                        id="conversation-attachment-trigger"
                        class="conversation-stage__icon-btn"
                        aria-label="Select image">
                        <svg
                            width="18"
                            height="16"
                            viewBox="0 0 18 16"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <g clip-path="url(#clip0_4940_28315)">
                                <path
                                    d="M8.98877 15.9995C6.77102 15.9995 4.55379 16.001 2.33604
                                        15.999C1.1628 15.998 0.227136 15.224 0.028805 14.0921C0.00368648
                                        13.9478 0.00159327 13.7989 0.00159327 13.6515C2.33696e-05 10.9794
                                        -0.000499932 8.30688 0.00106997 5.63482C0.00159327 4.24717 0.992203
                                        3.28168 2.41087 3.28014C2.56786 3.28014 2.72485 3.27757 2.88184
                                        3.28014C3.35648 3.28835 3.69192 3.07882 3.90176 2.66438C4.12521
                                        2.22323 4.35441 1.78413 4.57839 1.34298C5.03785 0.439117 5.78093
                                        -0.00357321 6.81236 2.17175e-05C8.28441 0.00567089 9.75593
                                        0.000535279 11.228 0.0015624C12.2254 0.00207596 12.9517 0.437576
                                        13.4023 1.31114C13.632 1.7564 13.8649 2.20063 14.0894
                                        2.64846C14.3045 3.07882 14.6483 3.28476 15.1391 3.28271C15.4782
                                        3.28168 15.8252 3.27243 16.1549 3.3356C17.2637 3.54976 17.9953
                                        4.45054 17.9974 5.57781C18.0016 7.58994 17.999 9.60259 17.999
                                        11.6147C17.999 12.3003 18.0011 12.9859 17.999 13.672C17.9943
                                        15.0268 17.0026 15.998 15.6227 15.9985C13.4117 15.9995 11.2008
                                        15.9985 8.9893 15.9985L8.98877 15.9995ZM8.9893 13.1246C11.4274
                                        13.1225 13.3924 11.2003 13.396 8.81427C13.3992 6.45138 11.4117
                                        4.50652 8.99819 4.51063C6.56641 4.51525 4.59984 6.45035 4.60298
                                        8.83584C4.60612 11.1972 6.58002 13.1266 8.9893 13.1246Z"
                                    fill="white"
                                />
                                <path
                                    d="M8.99187 11.8937C7.25294 11.8896 5.8552 10.5132 5.85938
                                        8.8082C5.86305 7.12167 7.27334 5.74327 8.9971 5.74121C10.736
                                        5.73916 12.1479 7.13245 12.1395 8.8421C12.1312 10.5327 10.7235
                                        11.8978 8.99187 11.8937Z"
                                    fill="white"
                                />
                            </g>
                            <defs>
                            <clipPath id="clip0_4940_28315">
                            <rect width="18" height="16" fill="white"/>
                            </clipPath>
                            </defs>
                        </svg>
                </button>

                <input type="file"
                       id="conversation-attachment-input"
                       accept="image/*"
                       hidden>
                <div class="conversation-stage__input-container">
                    <input type="text"
                        id="conversation-input"
                        class="conversation-stage__input"
                        maxlength="1000"
                        placeholder="Send a message..."
                        autocomplete="off">

                    <button type="submit"
                            id="conversation-send"
                            class="conversation-stage__send-btn"
                            aria-label="Send message">
                            <svg
                                width="17"
                                height="17"
                                viewBox="0 0 17 17"
                                fill="none"
                                xmlns="http://www.w3.org/2000/svg"
                            >
                                <path
                                    d="M16.5517 0.80819V1.13147C16.5272 1.20776 16.5022 1.28405
                                        16.4776 1.36034C14.9448 6.1181 13.4086 10.8746 11.8849
                                        15.6353C11.7418 16.0828 11.5241 16.419 11.0565 16.5517H10.7009C10.2703
                                        16.4289 10.0293 16.1418 9.89052 15.7172C9.3 13.9082 8.69267
                                        12.1052 8.08707 10.3009C8.04827 10.1858 8.06509 10.1052 8.13362
                                        10.0073C9.31509 8.32457 10.4931 6.63879 11.6711 4.95345C11.706
                                        4.90345 11.7375 4.85172 11.7707 4.80043C11.706 4.80948 11.6621
                                        4.83621 11.6203 4.86509C9.91767 6.04655 8.21465 7.22759 6.51465
                                        8.4125C6.41595 8.48146 6.33664 8.49224 6.22198 8.45345C4.44353
                                        7.8556 2.66595 7.25517 0.881465 6.67586C0.442672 6.53319 0.126724
                                        6.30474 0 5.85086V5.49526C0.123707 5.08147 0.390948 4.8319
                                        0.809914 4.70259C1.9556 4.34871 3.09397 3.97284 4.23534
                                        3.60517C7.475 2.56207 10.7151 1.51983 13.9543 0.475431C14.4336
                                        0.321552 14.9103 0.158621 15.3879 0C15.5065 0 15.625 0 15.7435
                                        0C15.8134 0.025431 15.8845 0.0478448 15.953 0.0762931C16.284
                                        0.212069 16.4543 0.480603 16.5517 0.80819Z"
                                    fill="white"
                                />
                            </svg>
                    </button>
                </div>
            </form>
        </div>

        <div id="conversation-report-modal" class="conversation-report-modal" hidden>
            <div class="conversation-report-modal__backdrop"></div>
            <div class="conversation-report-modal__dialog"
                 role="dialog"
                 aria-modal="true"
                 aria-labelledby="conversation-report-title">
                <h2 id="conversation-report-title" class="conversation-report-modal__title">Report this user</h2>
                <p class="conversation-report-modal__text">
                    So we can better assist in preventing this in the future, please help us understand the concern.
                </p>

                <label for="conversation-report-message" class="conversation-report-modal__label">
                    Provide a brief overview of the issue
                </label>
                <textarea id="conversation-report-message"
                          class="conversation-report-modal__textarea"
                          rows="5"
                          placeholder="I'd like to report..."></textarea>
                <div id="conversation-report-error"
                     class="conversation-report-modal__error"
                     style="color: #d9534f; margin-top: 8px; font-size: 14px;"
                     hidden></div>

                <div class="conversation-report-modal__actions">
                    <button type="button"
                            id="conversation-report-cancel"
                            class="conversation-report-modal__button
                                conversation-report-modal__button--secondary">
                        Cancel
                    </button>
                    <button type="button"
                            id="conversation-report-submit"
                            class="conversation-report-modal__button
                              conversation-report-modal__button--primary
                              btn btn--primary btn--icon">
                        Submit <i class="icon-forward-arrow"></i>
                    </button>
                </div>
            </div>
        </div>

        <div id="conversation-confirm-modal" class="conversation-confirm-modal" hidden>
            <div class="conversation-confirm-modal__backdrop"></div>
            <div class="conversation-confirm-modal__dialog"
                 role="dialog"
                 aria-modal="true"
                 aria-labelledby="conversation-confirm-title">
                <button type="button"
                        class="conversation-confirm-modal__close"
                        aria-label="Close confirmation popup"
                        data-conversation-confirm-close>
                    <span aria-hidden="true">&times;</span>
                </button>

                <div class="conversation-confirm-modal__icon" aria-hidden="true">
                    <svg
                        width="24"
                        height="24"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8">
                        <path d="M4 7h16"></path>
                        <path d="M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12"></path>
                        <path d="M9 7V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"></path>
                        <path d="M10 11v5"></path>
                        <path d="M14 11v5"></path>
                    </svg>
                </div>

                <h2 id="conversation-confirm-title" class="conversation-confirm-modal__title">Are you sure?</h2>
                <p id="conversation-confirm-text" class="conversation-confirm-modal__text"></p>

                <div class="conversation-confirm-modal__actions">
                    <button type="button"
                            id="conversation-confirm-submit"
                            class="conversation-confirm-modal__button conversation-confirm-modal__button--primary">
                    </button>
                    <button type="button"
                            id="conversation-confirm-cancel"
                            class="conversation-confirm-modal__button conversation-confirm-modal__button--secondary">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
</section>
