export type Item = {
  id: number;
  slug: string;
  title: string;
  summary: string;
  eyebrow: string;
  dateLabel: string;
  location: string;
  price: string;
  priceNumber: number;
  minutes: string;
  nights: string;
  accent: string;
  imageUrl: string;
  category: string;
  level: string;
};

export type PriceRange = {
  label: string;
  min: number;
  max: number;
};

export type ItemsResponse = {
  items: Item[];
  filters: {
    categories: string[];
    levels: string[];
    destinations: string[];
    priceRanges: PriceRange[];
    priceBounds: {
      min: number;
      max: number;
    };
  };
  content: {
    breadcrumbs: string[];
    title: string;
    subtitle: string;
    destination: string;
    checkInLabel: string;
    checkOutLabel: string;
    peopleLabel: string;
    mobileDestination: string;
    mobileDetails: string;
    ctaTitle: string;
    ctaButton: string;
    ctaImage: string;
  };
};

const fallback: ItemsResponse = {
  items: [],
  filters: {
    categories: [],
    levels: [],
    destinations: [],
    priceRanges: [],
    priceBounds: {
      min: 0,
      max: 0
    }
  },
  content: {
    breadcrumbs: ["Αρχική", "Ελλάδα", "Πακέτα"],
    title: "ΕΛΛΑΔΑ",
    subtitle: "Πακέτα - Προσφορές",
    destination: "Ελλάδα",
    checkInLabel: "Check In",
    checkOutLabel: "Check Out",
    peopleLabel: "Αριθμός ατόμων",
    mobileDestination: "ΠΕΛΟΠΟΝΝΗΣΟΣ",
    mobileDetails: "03/08/2023 - 08/08/2023 • 2 Ενήλικες",
    ctaTitle: "ΔΕ ΒΡΗΚΑΤΕ ΑΥΤΟ ΠΟΥ ΨΑΧΝΕΤΕ;",
    ctaButton: "Επικοινωνήστε μαζί μας",
    ctaImage: ""
  }
};

export async function getItems(): Promise<ItemsResponse> {
  const baseUrl = process.env.WORDPRESS_API_URL ?? "http://localhost:8080/wp-json/nelios/v1";

  try {
    const response = await fetch(`${baseUrl}/items`, {
      cache: "no-store"
    });

    if (!response.ok) {
      return fallback;
    }

    return (await response.json()) as ItemsResponse;
  } catch {
    return fallback;
  }
}
