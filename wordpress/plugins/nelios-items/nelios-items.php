<?php
/**
 * Plugin Name: Nelios Items
 * Description: Registers and seeds the headless items custom post type for the Nelios technical exercise.
 * Version: 1.0.0
 * Author: Nelios Exercise
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('init', 'nelios_register_items_content');
add_action('rest_api_init', 'nelios_register_items_routes');
register_activation_hook(__FILE__, 'nelios_activate_items_plugin');

function nelios_register_items_content(): void
{
    register_post_type('item', [
        'labels' => [
            'name' => 'Items',
            'singular_name' => 'Item',
        ],
        'public' => true,
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-screenoptions',
        'supports' => ['title', 'editor', 'excerpt', 'thumbnail'],
        'rewrite' => ['slug' => 'items'],
    ]);

    register_taxonomy('item_category', ['item'], [
        'labels' => [
            'name' => 'Item Categories',
            'singular_name' => 'Item Category',
        ],
        'public' => true,
        'show_in_rest' => true,
        'hierarchical' => true,
        'rewrite' => ['slug' => 'item-category'],
    ]);

    register_taxonomy('item_level', ['item'], [
        'labels' => [
            'name' => 'Item Levels',
            'singular_name' => 'Item Level',
        ],
        'public' => true,
        'show_in_rest' => true,
        'hierarchical' => false,
        'rewrite' => ['slug' => 'item-level'],
    ]);

    foreach (['eyebrow', 'date_label', 'location', 'price', 'minutes', 'accent', 'image_url', 'nights'] as $key) {
        register_post_meta('item', $key, [
            'single' => true,
            'type' => 'string',
            'show_in_rest' => true,
            'sanitize_callback' => 'sanitize_text_field',
            'auth_callback' => '__return_true',
        ]);
    }
}

function nelios_activate_items_plugin(): void
{
    nelios_register_items_content();
    nelios_seed_items();
    flush_rewrite_rules();
}

function nelios_seed_items(): void
{
    if ((int) get_option('nelios_items_seeded') >= 3) {
        return;
    }

    $existing_posts = get_posts([
        'post_type' => 'item',
        'post_status' => 'any',
        'numberposts' => -1,
        'fields' => 'ids',
    ]);

    foreach ($existing_posts as $post_id) {
        wp_delete_post((int) $post_id, true);
    }

    foreach (['item_category', 'item_level'] as $taxonomy) {
        $terms = get_terms([
            'taxonomy' => $taxonomy,
            'hide_empty' => false,
            'fields' => 'ids',
        ]);

        if (!is_wp_error($terms)) {
            foreach ($terms as $term_id) {
                wp_delete_term((int) $term_id, $taxonomy);
            }
        }
    }

    $categories = ['Πακέτα', 'Ξενοδοχεία'];
    $levels = ['Δημοφιλή', 'Νέα'];

    foreach ($categories as $category) {
        wp_insert_term($category, 'item_category');
    }

    foreach ($levels as $level) {
        wp_insert_term($level, 'item_level');
    }

    $items = [
        ['title' => 'Καλαμάτα: Το απόλυτο beach break 4* στην άκρη του Ιουνίου', 'category' => 'Πακέτα', 'level' => 'Δημοφιλή', 'eyebrow' => '3 διανυκτερεύσεις', 'date' => 'Ιούνιος', 'location' => 'Καλαμάτα', 'price' => '188€', 'minutes' => 'Πρωινό', 'nights' => '3 νύχτες', 'accent' => '#009b5a', 'image' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=900&q=80', 'summary' => 'Παραθαλάσσιο πακέτο με άμεση πρόσβαση στην παραλία και χαλαρό πρόγραμμα.'],
        ['title' => 'Γαλαξίδι: Μια safe επιλογή για weekend με θέα', 'category' => 'Πακέτα', 'level' => 'Νέα', 'eyebrow' => '2 διανυκτερεύσεις', 'date' => 'Ιούλιος', 'location' => 'Γαλαξίδι', 'price' => '115€', 'minutes' => 'Ημιδιατροφή', 'nights' => '2 νύχτες', 'accent' => '#009b5a', 'image' => 'https://images.unsplash.com/photo-1513622470522-26c3c8a854bc?auto=format&fit=crop&w=900&q=80', 'summary' => 'Κομψή απόδραση σε ξενώνα κοντά στη θάλασσα και στα σοκάκια.'],
        ['title' => 'Καλαμάτα: Στο ιστορικό κέντρο με beach day στο πρόγραμμα', 'category' => 'Ξενοδοχεία', 'level' => 'Δημοφιλή', 'eyebrow' => '3 διανυκτερεύσεις', 'date' => 'Ιούνιος', 'location' => 'Καλαμάτα', 'price' => '118€', 'minutes' => 'Πρωινό', 'nights' => '3 νύχτες', 'accent' => '#009b5a', 'image' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=900&q=80', 'summary' => 'Άνετη βάση για πόλη και θάλασσα με γρήγορη πρόσβαση στο κέντρο.'],
        ['title' => 'Καλαμάτα: Sun & city στο πιο εύκολο ταξίδι της σεζόν', 'category' => 'Πακέτα', 'level' => 'Νέα', 'eyebrow' => '3 διανυκτερεύσεις', 'date' => 'Αύγουστος', 'location' => 'Καλαμάτα', 'price' => '164€', 'minutes' => 'Πρωινό', 'nights' => '3 νύχτες', 'accent' => '#009b5a', 'image' => 'https://images.unsplash.com/photo-1500375592092-40eb2168fd21?auto=format&fit=crop&w=900&q=80', 'summary' => 'Καλοκαιρινή επιλογή για ζευγάρια με ήρεμο ρυθμό και κοντινές παραλίες.'],
        ['title' => 'Καλαμάτα: City resort με θέα και γρήγορη πρόσβαση', 'category' => 'Ξενοδοχεία', 'level' => 'Δημοφιλή', 'eyebrow' => '4 διανυκτερεύσεις', 'date' => 'Ιούλιος', 'location' => 'Καλαμάτα', 'price' => '130€', 'minutes' => 'Πρωινό', 'nights' => '4 νύχτες', 'accent' => '#009b5a', 'image' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=900&q=80', 'summary' => 'Ξενοδοχείο με πισίνα, καθαρές γραμμές και εύκολη μετακίνηση.'],
        ['title' => 'Καλαμάτα: Εμπειρία spa 2χ10', 'category' => 'Ξενοδοχεία', 'level' => 'Νέα', 'eyebrow' => '4 διανυκτερεύσεις', 'date' => 'Ιούνιος', 'location' => 'Καλαμάτα', 'price' => '454€', 'minutes' => 'Spa', 'nights' => '4 νύχτες', 'accent' => '#009b5a', 'image' => 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=900&q=80', 'summary' => 'Wellness πρόταση με θεραπείες, ήσυχο περιβάλλον και premium παροχές.'],
        ['title' => 'Καλαμάτα: Χρώματα της άνοιξης', 'category' => 'Πακέτα', 'level' => 'Δημοφιλή', 'eyebrow' => '4 διανυκτερεύσεις', 'date' => 'Μάιος', 'location' => 'Καλαμάτα', 'price' => '475€', 'minutes' => 'Πρωινό', 'nights' => '4 νύχτες', 'accent' => '#009b5a', 'image' => 'https://images.unsplash.com/photo-1500534314209-a25ddb2bd429?auto=format&fit=crop&w=900&q=80', 'summary' => 'Ανοιξιάτικο πακέτο με εικόνες πόλης, θάλασσας και κήπων.'],
        ['title' => 'Καλαμάτα: Sea view resort ιδανικό για 5 ή 7 νύχτες', 'category' => 'Ξενοδοχεία', 'level' => 'Δημοφιλή', 'eyebrow' => '5 διανυκτερεύσεις', 'date' => 'Αύγουστος', 'location' => 'Καλαμάτα', 'price' => '908€', 'minutes' => 'Πρωινό', 'nights' => '5 νύχτες', 'accent' => '#009b5a', 'image' => 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?auto=format&fit=crop&w=900&q=80', 'summary' => 'Μεγάλο resort με άνετες βεράντες και καλοκαιρινή ατμόσφαιρα.'],
        ['title' => 'Καλαμάτα: Φινάλε με παραλία 5*', 'category' => 'Πακέτα', 'level' => 'Νέα', 'eyebrow' => '4 διανυκτερεύσεις', 'date' => 'Σεπτέμβριος', 'location' => 'Καλαμάτα', 'price' => '118€', 'minutes' => 'Πρωινό', 'nights' => '4 νύχτες', 'accent' => '#009b5a', 'image' => 'https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=900&q=80', 'summary' => 'Ήσυχο resort για late summer διακοπές με θέα στη θάλασσα.'],
        ['title' => 'Καλαμάτα: Το κομψό πακέτο για sea view stay', 'category' => 'Ξενοδοχεία', 'level' => 'Νέα', 'eyebrow' => '3 διανυκτερεύσεις', 'date' => 'Ιούλιος', 'location' => 'Καλαμάτα', 'price' => '188€', 'minutes' => 'Πρωινό', 'nights' => '3 νύχτες', 'accent' => '#009b5a', 'image' => 'https://images.unsplash.com/photo-1506929562872-bb421503ef21?auto=format&fit=crop&w=900&q=80', 'summary' => 'Μοντέρνο κατάλυμα με καθαρή αισθητική και φωτεινά δωμάτια.'],
        ['title' => 'Καλαμάτα: Blue lagoon escape 5*', 'category' => 'Πακέτα', 'level' => 'Δημοφιλή', 'eyebrow' => '4 διανυκτερεύσεις', 'date' => 'Αύγουστος', 'location' => 'Καλαμάτα', 'price' => '233,65€', 'minutes' => 'Πρωινό', 'nights' => '4 νύχτες', 'accent' => '#009b5a', 'image' => 'https://images.unsplash.com/photo-1573843981267-be1999ff37cd?auto=format&fit=crop&w=900&q=80', 'summary' => 'Πισίνα, γαλάζια νερά και resort εμπειρία για ξεκούραστες μέρες.'],
        ['title' => 'Καλαμάτα: Ζεστή λιτή πολυτέλεια 4*', 'category' => 'Ξενοδοχεία', 'level' => 'Νέα', 'eyebrow' => '4 διανυκτερεύσεις', 'date' => 'Ιούνιος', 'location' => 'Καλαμάτα', 'price' => '855€', 'minutes' => 'Πρωινό', 'nights' => '4 νύχτες', 'accent' => '#009b5a', 'image' => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=900&q=80', 'summary' => 'Άνετο δωμάτιο με ξύλινες υφές, minimal διάθεση και premium ύπνο.'],
        ['title' => 'Καλοκαίρι στο Kalogria Beach Hotel 4* στην Αχαΐα με το Ι.Χ σας', 'category' => 'Πακέτα', 'level' => 'Δημοφιλή', 'eyebrow' => '2 ημέρες / 1 νύχτα', 'date' => 'Ιούλιος', 'location' => 'Αχαΐα', 'price' => '158€', 'minutes' => 'Πρωινό', 'nights' => '1 νύχτα', 'accent' => '#009b5a', 'image' => 'https://images.unsplash.com/photo-1582719508461-905c673771fd?auto=format&fit=crop&w=900&q=80', 'summary' => 'Οικογενειακό beach hotel με πισίνες, αθλητικές εγκαταστάσεις και εύκολη οδική πρόσβαση.'],
        ['title' => 'Καλοκαίρι στο Porto Heli 4* sup. με το Ι.Χ σας', 'category' => 'Πακέτα', 'level' => 'Δημοφιλή', 'eyebrow' => '2 ημέρες / 1 νύχτα', 'date' => 'Ιούλιος', 'location' => 'Πόρτο Χέλι', 'price' => '115€', 'minutes' => 'Πρωινό', 'nights' => '1 νύχτα', 'accent' => '#009b5a', 'image' => 'https://images.unsplash.com/photo-1519046904884-53103b34b206?auto=format&fit=crop&w=900&q=80', 'summary' => 'Ήρεμη παραθαλάσσια διαμονή με καθαρά νερά και σύντομη απόδραση από την Αθήνα.'],
        ['title' => 'Καλοκαίρι στο Barcelo Hydra Beach 5* lux στη Θερμησία Ερμιονίδας', 'category' => 'Πακέτα', 'level' => 'Νέα', 'eyebrow' => '2 ημέρες / 1 νύχτα', 'date' => 'Αύγουστος', 'location' => 'Ερμιονίδα', 'price' => '116€', 'minutes' => 'Ημιδιατροφή', 'nights' => '1 νύχτα', 'accent' => '#009b5a', 'image' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=900&q=80', 'summary' => 'Resort εμπειρία μπροστά στη θάλασσα με μεγάλους κήπους και premium παροχές.'],
        ['title' => 'Πάργα: Ιόνια απόδραση με παραλία και βόλτες στο κάστρο', 'category' => 'Πακέτα', 'level' => 'Δημοφιλή', 'eyebrow' => '3 ημέρες / 2 νύχτες', 'date' => 'Ιούνιος', 'location' => 'Πάργα', 'price' => '149€', 'minutes' => 'Πρωινό', 'nights' => '2 νύχτες', 'accent' => '#009b5a', 'image' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=900&q=80', 'summary' => 'Σύντομη καλοκαιρινή εκδρομή με παραθαλάσσιο ξενοδοχείο και ελεύθερο πρόγραμμα.'],
        ['title' => 'Σύβοτα: Μικρή πολυτέλεια σε γαλάζιους κόλπους', 'category' => 'Πακέτα', 'level' => 'Νέα', 'eyebrow' => '4 ημέρες / 3 νύχτες', 'date' => 'Ιούλιος', 'location' => 'Σύβοτα', 'price' => '226€', 'minutes' => 'Πρωινό', 'nights' => '3 νύχτες', 'accent' => '#009b5a', 'image' => 'https://images.unsplash.com/photo-1506929562872-bb421503ef21?auto=format&fit=crop&w=900&q=80', 'summary' => 'Πακέτο για ζευγάρια με ήσυχο ρυθμό, πράσινο τοπίο και καθαρές παραλίες.'],
        ['title' => 'Ναύπλιο: Weekend με boutique διαμονή και θέα στην παλιά πόλη', 'category' => 'Πακέτα', 'level' => 'Δημοφιλή', 'eyebrow' => '2 ημέρες / 1 νύχτα', 'date' => 'Μάιος', 'location' => 'Ναύπλιο', 'price' => '89€', 'minutes' => 'Πρωινό', 'nights' => '1 νύχτα', 'accent' => '#009b5a', 'image' => 'https://images.unsplash.com/photo-1513622470522-26c3c8a854bc?auto=format&fit=crop&w=900&q=80', 'summary' => 'Πόλη, φαγητό και χαλαρή βόλτα στο Παλαμήδι με πρακτική διαμονή στο κέντρο.'],
        ['title' => 'Λευκάδα: Beach hopping με βάση κοντά στη Νικιάνα', 'category' => 'Πακέτα', 'level' => 'Νέα', 'eyebrow' => '5 ημέρες / 4 νύχτες', 'date' => 'Αύγουστος', 'location' => 'Λευκάδα', 'price' => '312€', 'minutes' => 'Πρωινό', 'nights' => '4 νύχτες', 'accent' => '#009b5a', 'image' => 'https://images.unsplash.com/photo-1500375592092-40eb2168fd21?auto=format&fit=crop&w=900&q=80', 'summary' => 'Ευέλικτο πακέτο για παραλίες, μικρές αποστάσεις και έντονο καλοκαιρινό χρώμα.'],
        ['title' => 'Χαλκιδική: All inclusive ημέρες δίπλα στην άμμο', 'category' => 'Πακέτα', 'level' => 'Δημοφιλή', 'eyebrow' => '4 ημέρες / 3 νύχτες', 'date' => 'Σεπτέμβριος', 'location' => 'Χαλκιδική', 'price' => '275€', 'minutes' => 'All inclusive', 'nights' => '3 νύχτες', 'accent' => '#009b5a', 'image' => 'https://images.unsplash.com/photo-1573843981267-be1999ff37cd?auto=format&fit=crop&w=900&q=80', 'summary' => 'Άνετη λύση για οικογένειες με φαγητό, πισίνα και οργανωμένη παραλία.'],
        ['title' => 'Πήλιο: Βουνό και θάλασσα σε ένα ήσυχο τετραήμερο', 'category' => 'Πακέτα', 'level' => 'Νέα', 'eyebrow' => '4 ημέρες / 3 νύχτες', 'date' => 'Ιούνιος', 'location' => 'Πήλιο', 'price' => '198€', 'minutes' => 'Πρωινό', 'nights' => '3 νύχτες', 'accent' => '#009b5a', 'image' => 'https://images.unsplash.com/photo-1500534314209-a25ddb2bd429?auto=format&fit=crop&w=900&q=80', 'summary' => 'Πράσινη απόδραση με κοντινές παραλίες, χωριά και χαλαρό πρόγραμμα οδήγησης.'],
    ];

    foreach ($items as $item) {
        $post_id = wp_insert_post([
            'post_type' => 'item',
            'post_status' => 'publish',
            'post_title' => $item['title'],
            'post_excerpt' => $item['summary'],
            'post_content' => $item['summary'],
        ]);

        if (is_wp_error($post_id)) {
            continue;
        }

        wp_set_object_terms($post_id, $item['category'], 'item_category');
        wp_set_object_terms($post_id, $item['level'], 'item_level');
        update_post_meta($post_id, 'eyebrow', $item['eyebrow']);
        update_post_meta($post_id, 'date_label', $item['date']);
        update_post_meta($post_id, 'location', $item['location']);
        update_post_meta($post_id, 'price', $item['price']);
        update_post_meta($post_id, 'minutes', $item['minutes']);
        update_post_meta($post_id, 'accent', $item['accent']);
        update_post_meta($post_id, 'image_url', $item['image']);
        update_post_meta($post_id, 'nights', $item['nights']);
    }

    update_option('nelios_items_seeded', 3);
}

function nelios_register_items_routes(): void
{
    register_rest_route('nelios/v1', '/items', [
        'methods' => 'GET',
        'callback' => 'nelios_get_items',
        'permission_callback' => '__return_true',
    ]);
}

function nelios_get_items(WP_REST_Request $request): WP_REST_Response
{
    $query = new WP_Query([
        'post_type' => 'item',
        'post_status' => 'publish',
        'posts_per_page' => 100,
        'orderby' => 'ID',
        'order' => 'ASC',
    ]);

    $items = array_map(static function (WP_Post $post): array {
        $category_terms = wp_get_post_terms($post->ID, 'item_category');
        $level_terms = wp_get_post_terms($post->ID, 'item_level');

        return [
            'id' => $post->ID,
            'slug' => $post->post_name,
            'title' => html_entity_decode(get_the_title($post), ENT_QUOTES, 'UTF-8'),
            'summary' => html_entity_decode(get_the_excerpt($post), ENT_QUOTES, 'UTF-8'),
            'eyebrow' => get_post_meta($post->ID, 'eyebrow', true),
            'dateLabel' => get_post_meta($post->ID, 'date_label', true),
            'location' => get_post_meta($post->ID, 'location', true),
            'price' => get_post_meta($post->ID, 'price', true),
            'priceNumber' => nelios_parse_price(get_post_meta($post->ID, 'price', true)),
            'minutes' => get_post_meta($post->ID, 'minutes', true),
            'accent' => get_post_meta($post->ID, 'accent', true),
            'imageUrl' => get_post_meta($post->ID, 'image_url', true),
            'nights' => get_post_meta($post->ID, 'nights', true),
            'category' => !empty($category_terms) && !is_wp_error($category_terms) ? $category_terms[0]->name : '',
            'level' => !empty($level_terms) && !is_wp_error($level_terms) ? $level_terms[0]->name : '',
        ];
    }, $query->posts);

    return rest_ensure_response([
        'items' => $items,
        'filters' => [
            'categories' => array_values(array_unique(array_filter(array_column($items, 'category')))),
            'levels' => array_values(array_unique(array_filter(array_column($items, 'level')))),
            'destinations' => array_values(array_unique(array_filter(array_column($items, 'location')))),
            'priceRanges' => [
                ['label' => 'Έως 50 €', 'min' => 0, 'max' => 50],
                ['label' => '50 - 150 €', 'min' => 50, 'max' => 150],
                ['label' => '150 - 500 €', 'min' => 150, 'max' => 500],
            ],
            'priceBounds' => [
                'min' => min(array_column($items, 'priceNumber')),
                'max' => max(array_column($items, 'priceNumber')),
            ],
        ],
        'content' => [
            'breadcrumbs' => ['Αρχική', 'Ελλάδα', 'Πακέτα'],
            'title' => 'ΕΛΛΑΔΑ',
            'subtitle' => 'Πακέτα - Προσφορές',
            'destination' => 'Ελλάδα',
            'checkInLabel' => 'Check In',
            'checkOutLabel' => 'Check Out',
            'peopleLabel' => 'Αριθμός ατόμων',
            'mobileDestination' => 'ΠΕΛΟΠΟΝΝΗΣΟΣ',
            'mobileDetails' => '03/08/2023 - 08/08/2023 • 2 Ενήλικες',
            'ctaTitle' => 'ΔΕ ΒΡΗΚΑΤΕ ΑΥΤΟ ΠΟΥ ΨΑΧΝΕΤΕ;',
            'ctaButton' => 'Επικοινωνήστε μαζί μας',
            'ctaImage' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1400&q=85',
        ],
    ]);
}

function nelios_parse_price(string $price): float
{
    $normalized = str_replace(['€', '.', ' '], '', $price);
    $normalized = str_replace(',', '.', $normalized);

    return (float) $normalized;
}
