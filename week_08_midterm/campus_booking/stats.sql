USE campus_booking;

-- Q1: Which students have booked which campus resources?
-- Required: INNER JOIN ... ON
SELECT
    r.resource_code,
    r.resource_name,
    b.student_name,
    b.booking_date,
    b.status AS booking_status
FROM resources r
INNER JOIN bookings b ON b.resource_id = r.id
ORDER BY b.booking_date, r.resource_code;

/*
Explanation: INNER JOIN only shows resources that have at least one matching booking
*/

-- Q2: How many bookings does each resource have, including resources with zero bookings?
-- Required: LEFT JOIN + COUNT(column) + GROUP BY
SELECT
    r.resource_code,
    r.resource_name,
    COUNT(b.id) AS booking_count
FROM resources r
LEFT JOIN bookings b ON b.resource_id = r.id
GROUP BY r.id, r.resource_code, r.resource_name
ORDER BY booking_count DESC, r.resource_code;

/*
Explanation: LEFT JOIN keeps resources with no bookings, and COUNT(b.id) counts
only real booking IDs, so resources with no bookings show 0
*/

-- Q3: Which resource types have total booking hours greater than 2 hours?
-- Required: GROUP BY + SUM + HAVING
SELECT
    r.resource_type,
    COUNT(b.id) AS total_bookings,
    SUM(TIME_TO_SEC(TIMEDIFF(b.end_time, b.start_time))) / 3600 AS total_hours
FROM resources r
INNER JOIN bookings b ON b.resource_id = r.id
GROUP BY r.resource_type
HAVING total_hours > 2
ORDER BY total_hours DESC;

/*
Explanation: GROUP BY creates one summary row per resource type, SUM adds the booking
durations, and HAVING filters the grouped results after aggregation
*/
