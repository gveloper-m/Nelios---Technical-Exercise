"use client";

import { Search, SlidersHorizontal, X } from "lucide-react";
import { useMemo, useState } from "react";
import type { ItemsResponse, PriceRange } from "../lib/items";

type Props = {
  data: ItemsResponse;
};

const allValue = "Όλα";
const histogramHeights = [26, 49, 28, 47, 28, 49, 26, 49, 28, 41, 34, 22, 25, 27, 31, 39, 29, 44, 36, 48, 41, 45, 29];

export function ItemsBoard({ data }: Props) {
  const defaultCategory = data.filters.categories[0] ?? allValue;
  const [category, setCategory] = useState(defaultCategory);
  const [level, setLevel] = useState(allValue);
  const [priceRange, setPriceRange] = useState<PriceRange | null>(null);
  const [minPrice, setMinPrice] = useState("");
  const [maxPrice, setMaxPrice] = useState("");
  const [sort, setSort] = useState("popular");
  const [visibleCount, setVisibleCount] = useState(9);
  const [activePopover, setActivePopover] = useState<"checkin" | "checkout" | "people" | "destination" | null>(null);
  const [checkIn, setCheckIn] = useState("18/4/2023");
  const [checkOut, setCheckOut] = useState("22/4/2023");
  const [adults, setAdults] = useState(2);
  const [children, setChildren] = useState(1);
  const [drawerOpen, setDrawerOpen] = useState(false);

  const filteredItems = useMemo(() => {
    const explicitMin = Number.parseFloat(minPrice);
    const explicitMax = Number.parseFloat(maxPrice);
    const min = Number.isFinite(explicitMin) ? explicitMin : priceRange?.min;
    const max = Number.isFinite(explicitMax) ? explicitMax : priceRange?.max;

    const results = data.items.filter((item) => {
      const matchesCategory = category === allValue || item.category === category;
      const matchesLevel = level === allValue || item.level === level;
      const matchesMin = min === undefined || item.priceNumber >= min;
      const matchesMax = max === undefined || item.priceNumber <= max;

      return matchesCategory && matchesLevel && matchesMin && matchesMax;
    });

    return [...results].sort((a, b) => {
      if (sort === "price-low") {
        return a.priceNumber - b.priceNumber;
      }

      if (sort === "price-high") {
        return b.priceNumber - a.priceNumber;
      }

      if (sort === "new") {
        return b.id - a.id;
      }

      return a.id - b.id;
    });
  }, [category, data.items, level, maxPrice, minPrice, priceRange, sort]);

  const hasFilters = category !== defaultCategory || level !== allValue || priceRange !== null || minPrice !== "" || maxPrice !== "";
  const activeCategoryLabel = category === allValue ? data.content.destination : category;
  const visibleItems = filteredItems.slice(0, visibleCount);
  const remainingItems = Math.max(filteredItems.length - visibleItems.length, 0);

  function clearFilters() {
    setCategory(defaultCategory);
    setLevel(allValue);
    setPriceRange(null);
    setMinPrice("");
    setMaxPrice("");
    setVisibleCount(9);
  }

  return (
    <>
      <header className="page-header">
        <nav className="breadcrumbs" aria-label="Breadcrumb">
          {data.content.breadcrumbs.map((crumb) => (
            <span key={crumb}>{crumb}</span>
          ))}
        </nav>

        <h1>{data.content.title}</h1>
        <p>{data.content.subtitle}</p>

        <div className="tabs" role="tablist" aria-label="Τύπος αποτελεσμάτων">
          {data.filters.categories.map((option) => (
            <button
              aria-selected={category === option}
              className={category === option ? "is-active" : ""}
              key={option}
              onClick={() => setCategory(option)}
              role="tab"
              type="button"
            >
              {option === "Πακέτα" ? "Εκδρομές" : option}
            </button>
          ))}
        </div>

        <form className="search-strip" aria-label="Αναζήτηση πακέτων" onSubmit={(event) => event.preventDefault()}>
          <button
            className={activePopover === "destination" ? "search-field-block is-open" : "search-field-block"}
            onClick={() => setActivePopover(activePopover === "destination" ? null : "destination")}
            type="button"
          >
            <span>Προορισμός</span>
            <strong>{data.content.destination}</strong>
          </button>
          <button
            className={activePopover === "checkin" ? "search-field-block is-open" : "search-field-block"}
            onClick={() => setActivePopover(activePopover === "checkin" ? null : "checkin")}
            type="button"
          >
            <span>{data.content.checkInLabel}</span>
            <strong>{checkIn || "Ημερομηνία"}</strong>
          </button>
          <button
            className={activePopover === "checkout" ? "search-field-block is-open" : "search-field-block"}
            onClick={() => setActivePopover(activePopover === "checkout" ? null : "checkout")}
            type="button"
          >
            <span>{data.content.checkOutLabel}</span>
            <strong>{checkOut || "Ημερομηνία"}</strong>
          </button>
          <button
            className={activePopover === "people" ? "search-field-block is-open" : "search-field-block"}
            onClick={() => setActivePopover(activePopover === "people" ? null : "people")}
            type="button"
          >
            <span>{data.content.peopleLabel}</span>
            <strong>{adults} Ενήλικες, {children} Παιδί</strong>
          </button>
          <div className="search-wrapper">
          <button className="search-submit" type="button" onClick={() => setActivePopover(null)}>
            <Search size={14} strokeWidth={2.4} aria-hidden="true" />
            Αναζήτηση
          </button>
          </div>

          {activePopover === "checkin" || activePopover === "checkout" ? (
            <CalendarPopover
              selected={activePopover === "checkin" ? checkIn : checkOut}
              onSelect={(date) => {
                if (activePopover === "checkin") {
                  setCheckIn(date);
                  setActivePopover("checkout");
                } else {
                  setCheckOut(date);
                  setActivePopover(null);
                }
              }}
            />
          ) : null}

          {activePopover === "destination" ? (
            <DestinationPopover destination={data.content.destination} />
          ) : null}

          {activePopover === "people" ? (
            <PeoplePopover
              adults={adults}
              children={children}
              onAdultsChange={setAdults}
              onChildrenChange={setChildren}
            />
          ) : null}
        </form>
      </header>

      <section className="listing" aria-labelledby="listing-title">
        <div className="mobile-destination">
          <div>
            <strong>{data.content.mobileDestination}</strong>
            <span>{data.content.mobileDetails}</span>
          </div>
          <button aria-label="Επεξεργασία προορισμού" type="button">↗</button>
        </div>

        <div className="listing-toolbar">
          <h2 id="listing-title">{filteredItems.length} διαθέσιμα πακέτα διακοπών</h2>
          <SortSelect value={sort} onChange={setSort} />
          <button className="mobile-filter-button" onClick={() => setDrawerOpen(true)} type="button">
            <SlidersHorizontal size={18} aria-hidden="true" />
            Φίλτρα
          </button>
        </div>

        <div className="listing-layout">
          <FilterPanel
            category={category}
            level={level}
            minPrice={minPrice}
            maxPrice={maxPrice}
            priceRange={priceRange}
            categories={data.filters.categories}
            levels={data.filters.levels}
            priceRanges={data.filters.priceRanges}
            onCategoryChange={setCategory}
            onLevelChange={setLevel}
            onMinPriceChange={setMinPrice}
            onMaxPriceChange={setMaxPrice}
            onPriceRangeChange={setPriceRange}
            onClear={clearFilters}
            hasFilters={hasFilters}
          />

          <div className="results">
            <div className="desktop-result-row">
              <span>{filteredItems.length} διαθέσιμα πακέτα διακοπών</span>
              <SortSelect value={sort} onChange={setSort} />
            </div>

            {filteredItems.length > 0 ? (
              <div className="cards-grid">
                {visibleItems.map((item) => (
                  <article className="package-card" key={item.id}>
                    <div className="package-card__media">
                      <img alt={item.title} src={item.imageUrl} />
                    </div>
                    <div className="package-card__body">
                      <span>{item.eyebrow}</span>
                      <h3>{item.title}</h3>
                      <div className="package-card__footer">
                        <strong>ΑΠΟ <span className="price-value">{item.price}</span></strong>
                        <button type="button">Κράτηση</button>
                      </div>
                    </div>
                  </article>
                ))}
              </div>
            ) : (
              <div className="empty-state" role="status">
                <h3>Δεν βρέθηκαν πακέτα</h3>
                <p>Δοκιμάστε διαφορετικό φίλτρο τιμής ή κατηγορίας.</p>
                <button onClick={clearFilters} type="button">Καθαρισμός φίλτρων</button>
              </div>
            )}

            {remainingItems > 0 ? (
              <button className="load-more" onClick={() => setVisibleCount((current) => current + 9)} type="button">
                Δείτε περισσότερα ({remainingItems})
              </button>
            ) : null}
          </div>
        </div>

        <section className="escape-banner">
          <img alt="" src={data.content.ctaImage} />
          <div>
            <h2>{data.content.ctaTitle}</h2>
            <button type="button">
              {data.content.ctaButton}
              <SendIcon />
            </button>
          </div>
        </section>

        {drawerOpen ? (
          <div className="filter-drawer" role="dialog" aria-modal="true" aria-label="Φίλτρα">
            <div className="filter-drawer__backdrop" onClick={() => setDrawerOpen(false)} />
            <div className="filter-drawer__panel">
              <button className="drawer-close" onClick={() => setDrawerOpen(false)} aria-label="Κλείσιμο φίλτρων" type="button">
                <X size={18} aria-hidden="true" />
              </button>
              <FilterPanel
                category={category}
                level={level}
                minPrice={minPrice}
                maxPrice={maxPrice}
                priceRange={priceRange}
                categories={data.filters.categories}
                levels={data.filters.levels}
                priceRanges={data.filters.priceRanges}
                onCategoryChange={setCategory}
                onLevelChange={setLevel}
                onMinPriceChange={setMinPrice}
                onMaxPriceChange={setMaxPrice}
                onPriceRangeChange={setPriceRange}
                onClear={clearFilters}
                hasFilters={hasFilters}
              />
              <button className="apply-button" onClick={() => setDrawerOpen(false)} type="button">Εφαρμογή</button>
            </div>
          </div>
        ) : null}
      </section>
    </>
  );
}

function CalendarPopover({ selected, onSelect }: { selected: string; onSelect: (date: string) => void }) {
  const aprilDays = Array.from({ length: 31 }, (_, index) => index + 1);
  const mayDays = Array.from({ length: 31 }, (_, index) => index + 1);

  return (
    <div className="calendar-popover">
      <CalendarMonth month="APRIL 2023" days={aprilDays} offset={5} selected={selected} onSelect={onSelect} />
      <CalendarMonth month="MAY 2023" days={mayDays} offset={1} selected={selected} onSelect={onSelect} />
    </div>
  );
}

function CalendarMonth({
  month,
  days,
  offset,
  selected,
  onSelect
}: {
  month: string;
  days: number[];
  offset: number;
  selected: string;
  onSelect: (date: string) => void;
}) {
  const monthNumber = month.startsWith("APRIL") ? 4 : 5;

  return (
    <div className="calendar-month">
      <h3>{month}</h3>
      <div className="calendar-weekdays">
        {["M", "T", "W", "T", "F", "S", "S"].map((day, index) => (
          <span key={`${day}-${index}`}>{day}</span>
        ))}
      </div>
      <div className="calendar-grid">
        {Array.from({ length: offset }).map((_, index) => (
          <span key={`blank-${index}`} />
        ))}
        {days.map((day) => {
          const value = `${day}/${monthNumber}/2023`;
          return (
            <button className={selected === value ? "is-selected" : ""} key={value} onClick={() => onSelect(value)} type="button">
              {day}
            </button>
          );
        })}
      </div>
    </div>
  );
}

function PeoplePopover({
  adults,
  children,
  onAdultsChange,
  onChildrenChange
}: {
  adults: number;
  children: number;
  onAdultsChange: (value: number) => void;
  onChildrenChange: (value: number) => void;
}) {
  return (
    <div className="people-popover">
      <Stepper label="ΕΝΗΛΙΚΕΣ" hint="12 ετών +" value={adults} min={1} onChange={onAdultsChange} />
      <Stepper label="ΠΑΙΔΙΑ" hint="Έως 12 ετών" value={children} min={0} onChange={onChildrenChange} />
    </div>
  );
}

function Stepper({
  label,
  hint,
  value,
  min,
  onChange
}: {
  label: string;
  hint: string;
  value: number;
  min: number;
  onChange: (value: number) => void;
}) {
  return (
    <div className="stepper-row">
      <div>
        <strong>{label}</strong>
        <span>{hint}</span>
      </div>
      <div className="stepper">
        <button disabled={value <= min} onClick={() => onChange(Math.max(min, value - 1))} type="button">-</button>
        <span>{value}</span>
        <button onClick={() => onChange(value + 1)} type="button">+</button>
      </div>
    </div>
  );
}

function SortSelect({ value, onChange }: { value: string; onChange: (value: string) => void }) {
  return (
    <select aria-label="Ταξινόμηση" value={value} onChange={(event) => onChange(event.target.value)}>
      <option value="popular">Δημοφιλή</option>
      <option value="new">Νεότερα</option>
      <option value="price-low">Χαμηλότερη τιμή</option>
      <option value="price-high">Υψηλότερη τιμή</option>
    </select>
  );
}

function FilterPanel({
  category,
  level,
  minPrice,
  maxPrice,
  priceRange,
  categories,
  levels,
  priceRanges,
  onCategoryChange,
  onLevelChange,
  onMinPriceChange,
  onMaxPriceChange,
  onPriceRangeChange,
  onClear,
  hasFilters
}: {
  category: string;
  level: string;
  minPrice: string;
  maxPrice: string;
  priceRange: PriceRange | null;
  categories: string[];
  levels: string[];
  priceRanges: PriceRange[];
  onCategoryChange: (value: string) => void;
  onLevelChange: (value: string) => void;
  onMinPriceChange: (value: string) => void;
  onMaxPriceChange: (value: string) => void;
  onPriceRangeChange: (value: PriceRange | null) => void;
  onClear: () => void;
  hasFilters: boolean;
}) {
  return (
    <aside className="filters" aria-label="Φίλτρα">
      <h2>ΦΙΛΤΡΑ</h2>

      <div className="price-filter">
        <h3>ΕΥΡΟΣ ΤΙΜΗΣ</h3>
        <div className="price-inputs">
          <label>
            <span>Από</span>
            <input value={minPrice} onChange={(event) => onMinPriceChange(event.target.value)} placeholder="€" inputMode="numeric" />
          </label>
          <label>
            <span>Έως</span>
            <input value={maxPrice} onChange={(event) => onMaxPriceChange(event.target.value)} placeholder="€" inputMode="numeric" />
          </label>
        </div>
        <div className="histogram" aria-hidden="true">
          {histogramHeights.map((height, index) => (
            <i key={index} style={{ height: `${height}px` }} />
          ))}
        </div>
        <div className="range-inputs-wrapper">
          <input 
            type="range" 
            min="0" 
            max="1000" 
            value={minPrice || 0}
            onChange={(event) => onMinPriceChange(event.target.value)}
            className="range-input range-input-min"
            aria-label="Ελάχιστη τιμή"
          />
          <input 
            type="range" 
            min="0" 
            max="1000" 
            value={maxPrice || 1000}
            onChange={(event) => onMaxPriceChange(event.target.value)}
            className="range-input range-input-max"
            aria-label="Μέγιστη τιμή"
          />
        </div>
        <RadioList selected={priceRange?.label ?? ""} options={priceRanges} onChange={onPriceRangeChange} />
      </div>

      <CheckGroup label="ΦΙΛΤΡΟ" value={category} options={categories} onChange={onCategoryChange} />
      <CheckGroup label="ΦΙΛΤΡΟ" value={level} options={[allValue, ...levels]} onChange={onLevelChange} />

      {hasFilters ? (
        <button className="clear-filters" onClick={onClear} type="button">Καθαρισμός</button>
      ) : null}
    </aside>
  );
}

function SendIcon() {
  return (
    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none">
      <path
        d="M22 2L2 8.66667L11.5833 12.4167M22 2L15.3333 22L11.5833 12.4167M22 2L11.5833 12.4167"
        stroke="currentColor"
        strokeLinecap="round"
        strokeLinejoin="round"
        strokeWidth="2"
      />
    </svg>
  );
}

function RadioList({
  selected,
  options,
  onChange
}: {
  selected: string;
  options: PriceRange[];
  onChange: (value: PriceRange | null) => void;
}) {
  return (
    <div className="radio-list">
      {options.map((option) => (
        <label key={option.label}>
          <input checked={selected === option.label} name="price" onChange={() => onChange(option)} type="radio" />
          <span>{option.label}</span>
        </label>
      ))}
    </div>
  );
}

function CheckGroup({
  label,
  value,
  options,
  onChange
}: {
  label: string;
  value: string;
  options: string[];
  onChange: (value: string) => void;
}) {
  return (
    <fieldset className="check-group">
      <legend>{label}</legend>
      {options.map((option) => (
        <label key={option}>
          <input checked={value === option} onChange={() => onChange(option)} type="checkbox" />
          <span>{option === allValue ? "Όλα" : option}</span>
        </label>
      ))}
    </fieldset>
  );
}

function DestinationPopover({ destination }: { destination: string }) {
  const regions = [
    "Athens Center, Athens",
    "Athens & Coast, Nomos Attikis",
    "Ymittos Athens, Dafni-ymmittos",
    "Athens Eletherios Venizelos International Airport, Spata-artemida"
  ];

  return (
    <div className="destination-popover">
      <div className="destination-popover-header">
        <strong>Προορισμός</strong>
        <span>{destination}</span>
      </div>
      <h3>ΠΕΡΙΟΧΗ</h3>
      <ul className="destination-list">
        {regions.map((region) => (
          <li key={region}>{region}</li>
        ))}
      </ul>
    </div>
  );
}
