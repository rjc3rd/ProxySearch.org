<?php
    require_once "engines/text/text.php";
    class OSMRequest extends EngineRequest {
        // Added on the server Nov 27, 2026 (not in the local folder):
        // OpenStreetMap's place search refuses generic browser identities
        // (403) and asks applications to name themselves.
        public function __construct($opts, $mh) {
            parent::__construct($opts, $mh);
            if (isset($this->ch))
                curl_setopt($this->ch, CURLOPT_USERAGENT, "ProxySearch (https://proxysearch.org)");
        }

        public function get_request_url() {

            $query_encoded = str_replace("%22", "\"", urlencode($this->query));
            $results = array();

            // TODO allow the nominatim instance to be customised
            $url = "https://nominatim.openstreetmap.org/search?q=$query_encoded&format=json";

            return $url;
        }


        public function parse_results($response) {
            $json_response = json_decode($response, true);
            if (!$json_response)
                return array();

            $results = array();
            foreach ($json_response as $item) {
                array_push($results, array(
                    "title" => htmlspecialchars($item["name"] ?? ""),
                    "description" => htmlspecialchars($item["display_name"] ?? ""),
                    "url" => htmlspecialchars("https://www.openstreetmap.org/" . ($item["osm_type"] ?? "") . "/" . ($item["osm_id"] ?? "")),
                    "base_url" => "www.openstreetmap.org"
                ));
            }
            return $results;
        }

        public static function print_results($results, $opts) {
            TextSearch::print_results($results, $opts);
        }
    }
?>
