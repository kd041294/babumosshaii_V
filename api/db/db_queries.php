<?php

//Query to save call back request
$get_call_back = "INSERT INTO
        user_query (
        uq_user_full_name, 
        uq_user_number, 
        uq_user_email,
        uq_user_exp_heads, 
        uq_user_event_type, 
        uq_user_event_location, 
        uq_user_event_date,
        uq_additional_notes) 
        VALUES 
        (?, ?, ?, ?, ?, ?, ?, ?)";

//Query to get all the banquet list 
$get_banquet_list_query = "SELECT 
        tbh.id AS _id,
        tbh.tbh_hall_uniq_id AS _hall_uniq_id,
        tbh.tbh_user_id AS _user_id,
        tbh.tbh_user_uniq_id AS _user_uniq_id,
        tbh.tbh_person_name AS _person_name,
        tbh.tbh_person_contact AS _person_contact,
        tbh.tbh_website AS _website,
        tbh.tbh_hall_name AS _hall_name,
        tbh.tbh_hall_description AS _hall_description,
        tbh.tbh_hall_image_url AS _hall_image_url,
        tbh.tbh_hall_video_url AS _hall_video_url,
        tbh.tbh_flat_no AS _flat_no,
        tbh.tbh_address AS _address,
        tbh.tbh_city AS _city,
        tbh.tbh_state AS _state,
        tbh.tbh_pincode AS _pincode,
        tbh.tbh_landmark AS _landmark,
        tbh.tbh_location AS _location,
        tbh.tbh_total_capacity AS _total_capacity,
        tbh.tbh_seated_capacity AS _seated_capacity,
        tbh.tbh_floating_capacity AS _floating_capacity,
        tbh.tbh_number_of_floors AS _number_of_floors,
        tbh.tbh_hall_area_sqft AS _hall_area_sqft,
        tbh.tbh_number_of_halls AS _number_of_halls,
        tbh.tbh_ceiling_height AS _ceiling_height,
        tbh.tbh_hall_type AS _hall_type,
        tbh.tbh_air_conditioning AS _air_conditioning,
        tbh.tbh_stage_available AS _stage_available,
        tbh.tbh_stage_size AS _stage_size,
        tbh.tbh_dance_floor_available AS _dance_floor_available,
        tbh.tbh_is_parking_available AS _is_parking_available,
        tbh.tbh_parking_capacity_cars AS _parking_capacity_cars,
        tbh.tbh_parking_capacity_bikes AS _parking_capacity_bikes,
        tbh.tbh_changing_rooms AS _changing_rooms,
        tbh.tbh_restrooms AS _restrooms,
        tbh.tbh_accessible_facilities AS _accessible_facilities,
        tbh.tbh_lift_available AS _lift_available,
        tbh.tbh_sound_system_available AS _sound_system_available,
        tbh.tbh_wifi_available AS _wifi_available,
        tbh.tbh_power_backup_available AS _power_backup_available,
        tbh.tbh_seperate_kitchen_available AS _seperate_kitchen_available,
        tbh.tbh_inhouse_catering AS _inhouse_catering,
        tbh.tbh_outside_catering_allowed AS _outside_catering_allowed,
        tbh.tbh_per_plate_price_min AS _per_plate_price_min,
        tbh.tbh_per_plate_price_max AS _per_plate_price_max,
        tbh.tbh_alcohol_policy AS _alcohol_policy,
        tbh.tbh_inhouse_decor AS _inhouse_decor,
        tbh.tbh_outside_decor_allowed AS _outside_decor_allowed,
        tbh.tbh_theme_decor_support AS _theme_decor_support,
        tbh.tbh_furniture_provided AS _furniture_provided,
        tbh.tbh_rental_charge_type AS _rental_charge_type,
        tbh.tbh_rental_charge AS _rental_charge,
        tbh.tbh_advance_payment_percent AS _advance_payment_percent,
        tbh.tbh_booking_from AS _booking_from,
        tbh.tbh_booking_to AS _booking_to,
        tbh.tbh_cancellation_policy AS _cancellation_policy,
        tbh.tbh_peak_season_rates AS _peak_season_rates,
        tbh.tbh_off_season_rates AS _off_season_rates,
        tbh.tbh_fire_safety_certificate AS _fire_safety_certificate,
        tbh.tbh_food_license AS _food_license,
        tbh.tbh_event_permission_required AS _event_permission_required,
        tbh.tbh_created_at AS _created_dt,
        tbh.tbh_updated_at AS _updated_on,
        tbh.tbh_is_verified AS _is_verified,
        tbh.tbh_is_active AS _is_active,
        tbh.status AS _status,
        COALESCE(AVG(tbr.tbr_rating_value), 0) AS _avg_rating,
        COUNT(tbr.id) AS _rating_count
        FROM
        tbl_banquet_halls AS tbh
        LEFT JOIN
        tbl_banquet_hall_ratings AS tbr
        ON
        tbh.id = tbr.tbr_hall_id
        WHERE
        tbh.status = ?
        AND
        tbh.tbh_is_active = ?
        AND
        tbh.tbh_is_verified = ?
        GROUP BY
        tbh.id";

//Query to get all the banquet list 
$get_banquet_details_by_id_query = "SELECT 
        tbh.id AS _id,
        tbh.tbh_hall_uniq_id AS _hall_uniq_id,
        tbh.tbh_user_id AS _user_id,
        tbh.tbh_user_uniq_id AS _user_uniq_id,
        tbh.tbh_person_name AS _person_name,
        tbh.tbh_person_contact AS _person_contact,
        tbh.tbh_website AS _website,
        tbh.tbh_hall_name AS _hall_name,
        tbh.tbh_hall_description AS _hall_description,
        tbh.tbh_hall_image_url AS _hall_image_url,
        tbh.tbh_hall_video_url AS _hall_video_url,
        tbh.tbh_flat_no AS _flat_no,
        tbh.tbh_address AS _address,
        tbh.tbh_city AS _city,
        tbh.tbh_state AS _state,
        tbh.tbh_pincode AS _pincode,
        tbh.tbh_landmark AS _landmark,
        tbh.tbh_location AS _location,
        tbh.tbh_total_capacity AS _total_capacity,
        tbh.tbh_seated_capacity AS _seated_capacity,
        tbh.tbh_floating_capacity AS _floating_capacity,
        tbh.tbh_number_of_floors AS _number_of_floors,
        tbh.tbh_hall_area_sqft AS _hall_area_sqft,
        tbh.tbh_number_of_halls AS _number_of_halls,
        tbh.tbh_ceiling_height AS _ceiling_height,
        tbh.tbh_hall_type AS _hall_type,
        tbh.tbh_air_conditioning AS _air_conditioning,
        tbh.tbh_stage_available AS _stage_available,
        tbh.tbh_stage_size AS _stage_size,
        tbh.tbh_dance_floor_available AS _dance_floor_available,
        tbh.tbh_is_parking_available AS _is_parking_available,
        tbh.tbh_parking_capacity_cars AS _parking_capacity_cars,
        tbh.tbh_parking_capacity_bikes AS _parking_capacity_bikes,
        tbh.tbh_changing_rooms AS _changing_rooms,
        tbh.tbh_restrooms AS _restrooms,
        tbh.tbh_accessible_facilities AS _accessible_facilities,
        tbh.tbh_lift_available AS _lift_available,
        tbh.tbh_sound_system_available AS _sound_system_available,
        tbh.tbh_wifi_available AS _wifi_available,
        tbh.tbh_power_backup_available AS _power_backup_available,
        tbh.tbh_seperate_kitchen_available AS _seperate_kitchen_available,
        tbh.tbh_inhouse_catering AS _inhouse_catering,
        tbh.tbh_outside_catering_allowed AS _outside_catering_allowed,
        tbh.tbh_per_plate_price_min AS _per_plate_price_min,
        tbh.tbh_per_plate_price_max AS _per_plate_price_max,
        tbh.tbh_alcohol_policy AS _alcohol_policy,
        tbh.tbh_inhouse_decor AS _inhouse_decor,
        tbh.tbh_outside_decor_allowed AS _outside_decor_allowed,
        tbh.tbh_theme_decor_support AS _theme_decor_support,
        tbh.tbh_furniture_provided AS _furniture_provided,
        tbh.tbh_rental_charge_type AS _rental_charge_type,
        tbh.tbh_rental_charge AS _rental_charge,
        tbh.tbh_advance_payment_percent AS _advance_payment_percent,
        tbh.tbh_booking_from AS _booking_from,
        tbh.tbh_booking_to AS _booking_to,
        tbh.tbh_cancellation_policy AS _cancellation_policy,
        tbh.tbh_peak_season_rates AS _peak_season_rates,
        tbh.tbh_off_season_rates AS _off_season_rates,
        tbh.tbh_decorating_starting_price AS _decoration_charge,
        tbh.tbh_theme_decoration_price AS _theme_charge,
        tbh.tbh_florist_charge AS _flourist_charge,
        tbh.tbh_lighting_charge AS _lighting_charge,
        tbh.tbh_fire_safety_certificate AS _fire_safety_certificate,
        tbh.tbh_food_license AS _food_license,
        tbh.tbh_event_permission_required AS _event_permission_required,
        tbh.tbh_created_at AS _created_dt,
        tbh.tbh_updated_at AS _updated_on,
        tbh.tbh_is_verified AS _is_verified,
        tbh.tbh_is_active AS _is_active,
        tbh.status AS _status,
        COALESCE(AVG(tbr.tbr_rating_value), 0) AS _avg_rating,
        COUNT(tbr.id) AS _rating_count
        FROM
        tbl_banquet_halls AS tbh
        LEFT JOIN
        tbl_banquet_hall_ratings AS tbr
        ON
        tbh.id = tbr.tbr_hall_id
        WHERE
        tbh.status = ?
        AND
        tbh.tbh_is_active = ?
        AND
        tbh.id = ?
        GROUP BY
        tbh.id";

//Query to get hall reviews
$get_banquet_ratings_query = "SELECT
        tbr.id AS _id,
        tbr.tbr_hall_id AS _hall_id,
        tbr.tbr_user_id AS _user_id,
        tbr.tbr_rating_value AS _rating,
        tbr.tbr_review AS _review,
        tbr.tbr_created_at AS _created_on,
        tbr.tbr_updated_at AS _updated_on,
        tbr.status AS _status
        FROM
        tbl_banquet_hall_ratings AS tbr
        WHERE
        tbr.tbr_hall_id = ?
        AND tbr.status = ?";

//Query to create banquet visit
$create_banquet_visit_query = "INSERT INTO
        tbl_client_banquet_visit(
        tcbv_hall_id,
        tcbv_vendor_id,
        tcbv_client_name,
        tcbv_client_phone,
        tcbv_client_email,
        tcbv_visit_date)
        VALUES(?, ?, ?, ?, ?, ?)";

//Query to get review media's
$get_review_medias_query = "SELECT 
        tes.id AS _event_id,
        tes.tes_client_name AS _client_name,
        tes.tes_event_date AS _event_date,
        tr.id AS _review_id,

        /* ⭐ Ratings & Review */
        tr.tr_food_ratings        AS _food_rating,
        tr.tr_arrangement_ratings AS _arrangement_rating,
        tr.tr_behavior_ratings    AS _behavior_rating,
        tr.tr_review              AS _review_text,
        tr.tr_image               AS _review_image,

        /* 🖼 Images and 🎥 Videos */
        event_media.images AS images,
        event_media.videos AS videos

        FROM tbl_events_shedule AS tes

        LEFT JOIN (
                SELECT
                        term_event_id,
                        JSON_ARRAYAGG(
                                CASE
                                WHEN term_media_type = 'image' THEN
                                        JSON_OBJECT(
                                                'id', id,
                                                'url', term_media_url,
                                                'created_at', created_at,
                                                'status', status
                                        )
                                END
                        ) AS images,
                        JSON_ARRAYAGG(
                                CASE
                                WHEN term_media_type = 'video' THEN
                                        JSON_OBJECT(
                                                'id', id,
                                                'url', term_media_url,
                                                'created_at', created_at,
                                                'status', status
                                        )
                                END
                        ) AS videos
                FROM tbl_event_reviews_media
                WHERE status = 1
                GROUP BY term_event_id
        ) AS event_media
        ON event_media.term_event_id = tes.id

        LEFT JOIN tbl_review AS tr
        ON tr.tr_ticket_uniq_id COLLATE utf8mb4_unicode_ci
        = tes.tes_tkt_id COLLATE utf8mb4_unicode_ci
        AND tr.status = 1

        WHERE
        tes.status = 1
        AND tr.tr_review IS NOT NULL
        AND TRIM(tr.tr_review) <> ''

        ORDER BY tes.tes_event_date DESC";

//Query to fetch all the menu list
$get_all_bm_menu_list = "SELECT
    tbm.id AS _id,
    tbm.tbm_menu_code AS _menu_code,
    tbm.tbm_live_counters AS _live_counter,
    tbm.tbm_starter AS _starter,
    tbm.tbm_main_course AS _main_course,
    tbm.tbm_dessert AS _dessert,
    tbm.tbm_ads_on AS _Ads_on,
    tbm.tbm_beverages AS _beverages,
    tbm.tbm_arrange AS _arrange,
    tbm.tbm_heads AS _heads,
    tbm.tbm_price AS _price,
    tbm.tbm_discount AS _discount,
    tbm.tbm_create_dt AS _created_dt,
    tbm.tbm_update_dt AS _update_dt,
    tbm.status AS _status
    FROM
    `tbl_bm_menu` AS tbm
    WHERE
    tbm.status = ?
    ORDER BY tbm.tbm_price
    ASC";

//Query to fetch all the menu by id
$get_all_bm_menu_by_id = "SELECT
    tbm.id AS _id,
    tbm.tbm_menu_code AS _menu_code,
    tbm.tbm_live_counters AS _live_counter,
    tbm.tbm_starter AS _starter,
    tbm.tbm_main_course AS _main_course,
    tbm.tbm_dessert AS _dessert,
    tbm.tbm_ads_on AS _Ads_on,
    tbm.tbm_beverages AS _beverages,
    tbm.tbm_arrange AS _arrange,
    tbm.tbm_heads AS _heads,
    tbm.tbm_price AS _price,
    tbm.tbm_discount AS _discount,
    tbm.tbm_create_dt AS _created_dt,
    tbm.tbm_update_dt AS _update_dt,
    tbm.status AS _status
    FROM
    `tbl_bm_menu` AS tbm
    WHERE
    id = ?
    AND tbm.status = ?";

//get mehendi artists list query
$get_mehendi_package_list_query = "SELECT
    mep.id AS _id,
    mep.package_code AS _package_code,
    mep.views_count AS _views_count,
    mep.package_category AS _category,
    mep.package_title AS _package_title,
    mep.short_title AS _short_title,
    mep.description AS _description,
    mep.price AS _price,
    mep.discount_type AS _discount_type,
    mep.discount_value AS _discount_value,
    mep.final_price AS _final_price,
    mep.service_duration AS _service_duration,
    mep.person_covered AS _person_covered,
    mep.number_of_artist AS _no_of_artist,
    mep.package_includes AS _package_includes,
    mep.service_validity AS _service_validity,
    mep.features AS _features,
    mep.created_dt AS _created_dt,
    mep.updated_dt AS _last_updated,
    mep.is_approved AS _is_approved,
    mep.approved_dt AS _approved_on,
    mep.status AS _status,

    -- ✅ NEW FIELD
    ui.company_name AS _company_name,
    ui.serviceable_area AS _serviceable_area,

    -- Images
    GROUP_CONCAT(mpi.image_url SEPARATOR '||') AS _image_urls,
    GROUP_CONCAT(mpi.public_id SEPARATOR '||') AS _public_ids

FROM mehendi_packages AS mep

-- ✅ JOIN USER TABLE
LEFT JOIN user_info AS ui
    ON mep.user_id = ui.id
    AND mep.user_uniq_id = ui.unique_id

-- Images
LEFT JOIN mehendi_package_images AS mpi
    ON mep.id = mpi.package_id

WHERE mep.is_approved = :is_approved
AND mep.status = :status

GROUP BY mep.id";

//get mehendi package details by id query
$get_mehendi_package_details_by_id_query = <<<SQL
SELECT
    mep.id AS _id,
    mep.package_code AS _package_code,
    mep.package_category AS _category,
    mep.package_title AS _package_title,
    mep.short_title AS _short_title,
    mep.description AS _description,
    mep.price AS _price,
    mep.discount_type AS _discount_type,
    mep.discount_value AS _discount_value,
    mep.final_price AS _final_price,
    mep.service_duration AS _service_duration,
    mep.person_covered AS _person_covered,
    mep.number_of_artist AS _no_of_artist,
    mep.package_includes AS _package_includes,
    mep.service_validity AS _service_validity,
    mep.features AS _features,
    mep.created_dt AS _created_dt,
    mep.updated_dt AS _last_updated,
    mep.is_approved AS _is_approved,
    mep.approved_dt AS _approved_on,
    mep.status AS _status,

    ui.id AS _user_id,
    ui.unique_id AS _user_uniq_id,
    ui.company_name AS _company_name,
    ui.serviceable_area AS _serviceable_area,

    GROUP_CONCAT(DISTINCT mpi.image_url SEPARATOR '||') AS _image_urls,

    COUNT(DISTINCT ur.id) AS _total_reviews,
    ROUND(AVG(ur.rating),1) AS _avg_rating,

    GROUP_CONCAT(
        DISTINCT CONCAT(
            '{"name":"', ur.customer_name,
            '","rating":"', ur.rating,
            '","msg":"', REPLACE(ur.review_message, '"', '\\"'),
            '"}'
        ) SEPARATOR '||'
    ) AS _reviews_json

FROM mehendi_packages AS mep

LEFT JOIN user_info AS ui
    ON mep.user_id = ui.id
    AND mep.user_uniq_id = ui.unique_id

LEFT JOIN mehendi_package_images AS mpi
    ON mep.id = mpi.package_id

LEFT JOIN user_reviews AS ur
    ON mep.user_id = ur.user_id
    AND mep.user_uniq_id = ur.user_unique_id
    AND mep.id = ur.package_id
    AND ur.event_type = 'MEHENDI'

WHERE mep.id = :id
AND mep.is_approved = :is_approved
AND mep.status = :status

GROUP BY mep.id
SQL;

//query to save artist inquiry
$save_artist_inquiry_query = "INSERT INTO booking_leads(
    package_id,
    package_code,
    service_type, 
    customer_name,
    customer_phone,
    customer_email,
    event_date,
    event_time,
    event_location,
    message,
    number_of_people,
    artist_id,
    artist_uniq_id
) VALUES (
    :package_id,
    :package_code,
    :service_type,
    :customer_name,
    :customer_phone,
    :customer_email,
    :event_date,
    :event_time,
    :event_location,
    :message,
    :number_of_people,
    :artist_id,
    :artist_uniq_id
)";

//get makeup artists list query
$get_makeup_package_list_query = "SELECT
    mep.id AS _id,
    mep.package_code AS _package_code,
    mep.views_count AS _views_count,
    mep.package_category AS _category,
    mep.package_title AS _package_title,
    mep.short_title AS _short_title,
    mep.description AS _description,
    mep.price AS _price,
    mep.discount_type AS _discount_type,
    mep.discount_value AS _discount_value,
    mep.final_price AS _final_price,
    mep.service_duration AS _service_duration,
    mep.person_covered AS _person_covered,
    mep.number_of_artist AS _no_of_artist,
    mep.package_includes AS _package_includes,
    mep.service_validity AS _service_validity,
    mep.features AS _features,
    mep.created_dt AS _created_dt,
    mep.updated_dt AS _last_updated,
    mep.is_approved AS _is_approved,
    mep.approved_dt AS _approved_on,
    mep.status AS _status,

    -- ✅ NEW FIELD
    ui.company_name AS _company_name,
    ui.serviceable_area AS _serviceable_area,

    -- Images
    GROUP_CONCAT(mpi.image_url SEPARATOR '||') AS _image_urls,
    GROUP_CONCAT(mpi.public_id SEPARATOR '||') AS _public_ids

FROM makeup_packages AS mep

-- ✅ JOIN USER TABLE
LEFT JOIN user_info AS ui
    ON mep.user_id = ui.id
    AND mep.user_uniq_id = ui.unique_id

-- Images
LEFT JOIN makeup_package_images AS mpi
    ON mep.id = mpi.package_id

WHERE mep.is_approved = :is_approved
AND mep.status = :status

GROUP BY mep.id";


//get makeup package details by id query
$get_makeup_package_details_by_id_query = <<<SQL
SELECT
    mep.id AS _id,
    mep.package_code AS _package_code,
    mep.package_category AS _category,
    mep.package_title AS _package_title,
    mep.short_title AS _short_title,
    mep.description AS _description,
    mep.price AS _price,
    mep.discount_type AS _discount_type,
    mep.discount_value AS _discount_value,
    mep.final_price AS _final_price,
    mep.service_duration AS _service_duration,
    mep.person_covered AS _person_covered,
    mep.number_of_artist AS _no_of_artist,
    mep.package_includes AS _package_includes,
    mep.service_validity AS _service_validity,
    mep.features AS _features,
    mep.created_dt AS _created_dt,
    mep.updated_dt AS _last_updated,
    mep.is_approved AS _is_approved,
    mep.approved_dt AS _approved_on,
    mep.status AS _status,

    ui.id AS _user_id,
    ui.unique_id AS _user_uniq_id,
    ui.company_name AS _company_name,
    ui.serviceable_area AS _serviceable_area,

    GROUP_CONCAT(DISTINCT mpi.image_url SEPARATOR '||') AS _image_urls,

    COUNT(DISTINCT ur.id) AS _total_reviews,
    ROUND(AVG(ur.rating),1) AS _avg_rating,

    GROUP_CONCAT(
        DISTINCT CONCAT(
            '{"name":"', ur.customer_name,
            '","rating":"', ur.rating,
            '","msg":"', REPLACE(ur.review_message, '"', '\\"'),
            '"}'
        ) SEPARATOR '||'
    ) AS _reviews_json

FROM makeup_packages AS mep

LEFT JOIN user_info AS ui
    ON mep.user_id = ui.id
    AND mep.user_uniq_id = ui.unique_id

LEFT JOIN makeup_package_images AS mpi
    ON mep.id = mpi.package_id

LEFT JOIN user_reviews AS ur
    ON mep.user_id = ur.user_id
    AND mep.user_uniq_id = ur.user_unique_id
    AND mep.id = ur.package_id
    AND ur.event_type = 'MAKEUP'

WHERE mep.id = :id
AND mep.is_approved = :is_approved
AND mep.status = :status

GROUP BY mep.id
SQL;
