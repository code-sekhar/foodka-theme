<?php
if (!defined("ABSPATH")) {
    exit();
}
function foodka_series_fields()
{
    return [
        "hero" => [
            "kicker" => "Foodka Series · Original food journeys",
            "heading" => "Every plate.\nA story worth telling.",
            "description" =>
                "From Kolkata’s street corners to flavours beyond borders, follow Indrajit Lahiri in search of the people, places and traditions that make food unforgettable.",
            "button" => "Watch the latest",
            "button_2" => "Audience favourites",
            "image" => "",
            "alt" => "Foodka’s Indrajit Lahiri",
        ],
        "intro" => [
            "kicker" => "ROOTED IN BENGAL. ALWAYS CURIOUS.",
            "heading" => "A familiar voice.\nA fresh discovery.",
            "description" =>
                "Rediscover a neighbourhood favourite. Follow a regional food trail. Meet someone keeping a culinary tradition alive. Foodka Series brings these stories to the screen, one plate and one conversation at a time.",
            "pills" =>
                "Street food\nBengali food traditions\nRegional journeys\nPeople & culture",
        ],
        "latest" => [
            "kicker" => "FRESH FROM THE OFFICIAL CHANNEL",
            "heading" => "The latest discoveries.",
            "description" => "The newest uploads selected from Foodka Series.",
            "button" => "Refresh videos",
            "note" => "Videos are maintained by the Foodka team.",
        ],
        "popular" => [
            "kicker" => "THE STORIES YOU KEEP COMING BACK TO",
            "heading" => "Most watched.\nMuch loved.",
            "description" =>
                "Selected popular episodes from Foodka Series. View counts are manually maintained.",
            "button" => "Explore the channel",
            "url" => "https://www.youtube.com/@FoodkaSeries/videos",
            "note" => "View counts are snapshots and may change.",
        ],
        "cta" => [
            "kicker" => "THERE’S ALWAYS ANOTHER STORY",
            "heading" => "Come hungry.\nStay curious.",
            "description" =>
                "Subscribe to Foodka Series and follow the next journey on YouTube.",
            "button" => "Visit Foodka on YouTube",
            "url" => "https://www.youtube.com/@FoodkaSeries",
        ],
        "faq" => [
            "kicker" => "Foodka Series · Frequently asked questions",
            "heading" => "Follow the next food story.",
        ],
    ];
}
function foodka_series_value($section, $key)
{
    $fields = foodka_series_fields();
    return get_theme_mod(
        "foodka_series_" . $section . "_" . $key,
        $fields[$section][$key] ?? ""
    );
}
add_action("customize_register", function ($c) {
    $c->add_panel("foodka_series_panel", [
        "title" => "Foodka Series Page",
        "priority" => 160,
    ]);
    foreach (foodka_series_fields() as $section => $fields) {
        $sid = "foodka_series_" . $section;
        $c->add_section($sid, [
            "title" => ucfirst($section),
            "panel" => "foodka_series_panel",
        ]);
        foreach ($fields as $key => $default) {
            $id = $sid . "_" . $key;
            $url = in_array($key, ["url", "image"], true);
            $multi =
                in_array(
                    $key,
                    ["heading", "description", "pills", "note"],
                    true
                ) || strpos($key, "answer_") === 0;
            $c->add_setting($id, [
                "default" => $default,
                "sanitize_callback" => $url
                    ? "esc_url_raw"
                    : ($multi
                        ? "sanitize_textarea_field"
                        : "sanitize_text_field"),
            ]);
            $args = [
                "label" => ucwords(str_replace("_", " ", $key)),
                "section" => $sid,
            ];
            if ($key === "image") {
                $c->add_control(new WP_Customize_Image_Control($c, $id, $args));
            } else {
                $c->add_control(
                    $id,
                    $args + [
                        "type" => $url ? "url" : ($multi ? "textarea" : "text"),
                    ]
                );
            }
        }
    }
});

