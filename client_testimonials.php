<?php
require 'template_header.php';
$mediaRes = getEventReviewMedias();
?>
<title>Client Reviews & Media</title>

<style>
    .testimonials-page {
        padding-top: 2.5rem;
        padding-bottom: 5rem;
    }

    .testimonials-intro {
        position: relative;
        overflow: hidden;
        padding: clamp(2rem, 5vw, 3.5rem);
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 1.5rem;
        background:
            radial-gradient(circle at 90% 10%, rgba(250, 250, 210, 0.2), transparent 28%),
            linear-gradient(135deg, #b8183e 0%, #74152d 55%, #242424 100%);
        box-shadow: 0 18px 45px rgba(0, 0, 0, 0.2);
        color: #fff;
        text-align: center;
    }

    .testimonials-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0.75rem;
        color: #fafad2;
        font-size: 0.85rem;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
    }

    .testimonials-intro h1 {
        margin-bottom: 0.75rem;
        font-size: clamp(2rem, 5vw, 3.25rem);
        font-weight: 800;
        letter-spacing: -0.03em;
    }

    .testimonials-intro p {
        max-width: 650px;
        margin: 0 auto 1.5rem;
        color: rgba(255, 255, 255, 0.86);
        font-size: 1.05rem;
        line-height: 1.65;
    }

    .testimonials-intro-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        gap: 1rem;
    }

    .write-review-button {
        display: inline-flex;
        min-height: 48px;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 0.75rem 1.4rem;
        border: 0;
        border-radius: 50rem;
        background: #fafad2;
        color: #181818;
        font-weight: 700;
        text-decoration: none;
        transition: transform 0.2s ease, background-color 0.2s ease;
    }

    .write-review-button:hover,
    .write-review-button:focus-visible {
        transform: translateY(-2px);
        background: #ffe066;
        color: #181818;
    }

    .write-review-button:focus-visible,
    .review-media-button:focus-visible {
        outline: 3px solid #ffe066;
        outline-offset: 3px;
    }

    .reviews-count {
        color: rgba(255, 255, 255, 0.82);
        font-size: 0.95rem;
    }

    .reviews-grid {
        align-items: stretch;
    }

    .review-card {
        height: 100%;
        border: 1px solid rgba(24, 24, 24, 0.06);
        border-radius: 1.25rem;
        background: #fff;
        box-shadow: 0 8px 28px rgba(0, 0, 0, 0.1);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        overflow: hidden;
    }

    .review-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 16px 36px rgba(0, 0, 0, 0.16);
    }

    .review-header {
        display: flex;
        align-items: center;
        gap: 0.9rem;
        padding: 1.25rem 1.35rem;
        background: linear-gradient(135deg, #fff4f1, #fff);
        border-bottom: 1px solid #f2e8e6;
        color: #202020;
    }

    .review-avatar {
        display: grid;
        width: 48px;
        height: 48px;
        flex: 0 0 48px;
        place-items: center;
        border-radius: 50%;
        background: #b8183e;
        color: #fff;
        font-size: 1.2rem;
    }

    .review-client-name {
        margin: 0 0 0.25rem;
        font-size: 1.1rem;
        font-weight: 750;
    }

    .review-date {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        color: #626262;
        font-size: 0.85rem;
    }

    .review-card .card-body {
        display: flex;
        flex-direction: column;
        padding: 1.35rem;
    }

    .review-ratings {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0.5rem;
        margin-bottom: 1.25rem;
    }

    .review-rating {
        min-width: 0;
        padding: 0.7rem 0.55rem;
        border-radius: 0.8rem;
        background: #faf7f5;
        text-align: center;
    }

    .rating-label {
        display: block;
        margin-bottom: 0.35rem;
        color: #555;
        font-size: 0.78rem;
        font-weight: 650;
    }

    .rating-stars {
        display: block;
        color: #d79500;
        font-size: 0.85rem;
        letter-spacing: 0.02em;
        white-space: nowrap;
    }

    .rating-value {
        display: block;
        margin-top: 0.15rem;
        color: #777;
        font-size: 0.72rem;
    }

    .media-thumb {
        display: block;
        height: 100%;
        min-height: 180px;
        object-fit: cover;
        width: 100%;
        border-radius: 0.85rem;
    }

    .video-frame {
        width: 100%;
        aspect-ratio: 16 / 9;
        min-height: 200px;
        border-radius: 0.85rem;
        border: none;
        background: #181818;
    }

    .review-text {
        position: relative;
        margin: 0 0 1.25rem;
        padding: 1rem 1rem 1rem 1.1rem;
        border-left: 3px solid #b8183e;
        border-radius: 0 0.8rem 0.8rem 0;
        background: #fff8f6;
        color: #383838;
        font-size: 0.95rem;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .review-media-button {
        display: inline-flex;
        min-height: 44px;
        align-items: center;
        gap: 0.55rem;
        align-self: flex-start;
        margin-top: auto;
        padding: 0.65rem 1rem;
        border: 1px solid rgba(184, 24, 62, 0.25);
        border-radius: 50rem;
        background: #fff;
        color: #a01435;
        font-weight: 700;
        transition: background-color 0.2s ease, color 0.2s ease;
    }

    .review-media-button:hover {
        background: #b8183e;
        color: #fff;
    }

    .review-media-count {
        display: inline-grid;
        min-width: 1.45rem;
        height: 1.45rem;
        place-items: center;
        padding: 0 0.3rem;
        border-radius: 50rem;
        background: #fff1f4;
        color: #a01435;
        font-size: 0.75rem;
    }

    .review-media-button:hover .review-media-count {
        background: rgba(255, 255, 255, 0.2);
        color: #fff;
    }

    .review-media-section-title {
        margin-bottom: 0.75rem;
        color: #292929;
        font-size: 1rem;
        font-weight: 700;
    }

    .reviews-empty-state {
        padding: 3rem 1.5rem;
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 1.25rem;
        background: rgba(255, 255, 255, 0.06);
        color: #fff;
        text-align: center;
    }

    @media (max-width: 575.98px) {
        .testimonials-page {
            padding-top: 1.25rem;
        }

        .testimonials-intro {
            border-radius: 1.1rem;
        }

        .review-header,
        .review-card .card-body {
            padding: 1rem;
        }

        .review-ratings {
            gap: 0.35rem;
        }

        .review-rating {
            padding: 0.6rem 0.25rem;
        }

        .rating-label {
            font-size: 0.72rem;
        }

        .rating-stars {
            font-size: 0.75rem;
        }

        .media-thumb {
            min-height: 130px;
        }
    }
</style>
</head>

<body>

    <?php require 'navbar.php'; ?>
    <?php require 'quick_connect.php'; ?>

    <main class="container testimonials-page">
        <section class="testimonials-intro mb-5" aria-labelledby="testimonialsTitle">
            <div class="testimonials-eyebrow">
                <i class="bi bi-chat-heart-fill" aria-hidden="true"></i>
                Stories from our celebrations
            </div>
            <h1 id="testimonialsTitle">Kind words from our clients</h1>
            <p>See what clients share about the food, service, and care behind their special events.</p>
            <div class="testimonials-intro-actions">
                <a class="write-review-button" href="<?= htmlspecialchars(REVIEW_LINK) ?>">
                    <i class="bi bi-pencil-square" aria-hidden="true"></i>
                    Write a review
                </a>
                <span class="reviews-count">
                    <?= count($mediaRes) ?> <?= count($mediaRes) === 1 ? 'client review' : 'client reviews' ?>
                </span>
            </div>
        </section>

        <div class="row g-4 reviews-grid">

            <?php if (!empty($mediaRes)) : ?>
                <?php foreach ($mediaRes as $event) : ?>

                    <?php
                    $images = $event['images'] ?? [];
                    $videos = $event['videos'] ?? [];

                    if (is_string($images)) {
                        $images = json_decode($images, true);
                    }

                    if (is_string($videos)) {
                        $videos = json_decode($videos, true);
                    }

                    /* Remove null entries coming from CASE WHEN */
                    $images = array_values(array_filter((array)$images));
                    $videos = array_values(array_filter((array)$videos));
                    $modalId = 'reviewMediaModal' . (int)$event['_review_id'];
                    $mediaCount = count($images) + count($videos);
                    ?>

                    <div class="col-md-6 col-xl-4">
                        <div class="card review-card h-100">
                            <div class="review-header">
                                <div class="review-avatar" aria-hidden="true">
                                    <i class="bi bi-person-fill"></i>
                                </div>
                                <div>
                                    <h2 class="review-client-name"><?= htmlspecialchars($event['_client_name']) ?></h2>
                                    <div class="review-date">
                                        <i class="bi bi-calendar-event" aria-hidden="true"></i>
                                        Event date: <?= date('d M Y', strtotime($event['_event_date'])) ?>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body">
                                <?php if (!empty($event['_review_text'])) : ?>
                                    <div class="review-ratings" aria-label="Client ratings">
                                        <?php
                                        $ratings = [
                                            'Food' => $event['_food_rating'],
                                            'Arrangement' => $event['_arrangement_rating'],
                                            'Behavior' => $event['_behavior_rating']
                                        ];
                                        foreach ($ratings as $label => $rating) :
                                            $rating = max(0, min(5, (int)$rating));
                                        ?>
                                            <div class="review-rating">
                                                <span class="rating-label"><?= htmlspecialchars($label) ?></span>
                                                <span class="rating-stars" aria-label="<?= $rating ?> out of 5 stars">
                                                    <?= str_repeat('★', $rating) ?><span class="visually-hidden"> out of 5 stars</span>
                                                </span>
                                                <span class="rating-value"><?= $rating ?>/5</span>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>

                                    <blockquote class="review-text">
                                        <?= nl2br(htmlspecialchars($event['_review_text'])) ?>
                                    </blockquote>
                                <?php endif; ?>

                                <?php if ($mediaCount > 0) : ?>
                                    <button
                                        class="review-media-button"
                                        type="button"
                                        data-bs-toggle="modal"
                                        data-bs-target="#<?= htmlspecialchars($modalId) ?>"
                                        aria-label="View all <?= $mediaCount ?> review media items">
                                        <i class="bi bi-images" aria-hidden="true"></i>
                                        View review media
                                        <span class="review-media-count"><?= $mediaCount ?></span>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <?php if ($mediaCount > 0) : ?>
                        <div class="modal fade" id="<?= htmlspecialchars($modalId) ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                                <div class="modal-content border-0 rounded-4 overflow-hidden">
                                    <div class="modal-header">
                                        <div>
                                            <h2 class="modal-title fs-5 fw-bold">
                                                <?= htmlspecialchars($event['_client_name']) ?>'s review media
                                            </h2>
                                            <p class="text-muted small mb-0">Photos and videos from this event</p>
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <?php if (!empty($images)) : ?>
                                            <div class="mb-4">
                                                <h3 class="review-media-section-title">Event photos</h3>
                                                <div class="row g-3">
                                                    <?php foreach ($images as $img) : ?>
                                                        <div class="col-6 col-md-4">
                                                            <img
                                                                src="<?= htmlspecialchars($img['url']) ?>"
                                                                alt="Event photo shared by <?= htmlspecialchars($event['_client_name']) ?>"
                                                                class="media-thumb">
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>
                                        <?php endif; ?>

                                        <?php if (!empty($videos)) : ?>
                                            <div class="<?= !empty($images) ? 'mt-4' : '' ?>">
                                                <h3 class="review-media-section-title">Event videos</h3>
                                                <div class="row g-3">
                                                    <?php foreach ($videos as $video) : ?>
                                                        <div class="col-12 col-md-6">
                                                            <iframe
                                                                class="video-frame"
                                                                src="<?= htmlspecialchars($video['url']) ?>?rel=0"
                                                                title="Client review video"
                                                                allow="encrypted-media"
                                                                allowfullscreen>
                                                            </iframe>
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                <?php endforeach; ?>
            <?php else : ?>
                <div class="col">
                    <div class="reviews-empty-state">
                        <i class="bi bi-chat-square-heart fs-1 text-warning" aria-hidden="true"></i>
                        <h2 class="h4 mt-3">Reviews are on their way</h2>
                        <p class="mb-4">Be the first to share how we helped make your event special.</p>
                        <a class="write-review-button" href="<?= htmlspecialchars(REVIEW_LINK) ?>">
                            <i class="bi bi-pencil-square" aria-hidden="true"></i>
                            Write a review
                        </a>
                    </div>
                </div>
            <?php endif; ?>

        </div>
    </main>
    <div class="quick-connect-btn" id="quickConnectBtn" title="Quick Connect">
        <i class="fas fa-comments"></i>
    </div>
    <?php require 'quick_connect.php'; ?>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/common.js?v=1.4.0"></script>
</body>

</html>
