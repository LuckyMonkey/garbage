import { useEffect, useMemo, useRef, useState } from 'react';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import type { GisProps, GisSite } from '../types';

function markerColor(kind: string): string {
  switch (kind) {
    case 'inventory':
      return '#0f766e';
    case 'logistics':
      return '#7c3aed';
    case 'support':
      return '#ea580c';
    default:
      return '#22c55e';
  }
}

export function GisDemo({ sites: initialSites }: GisProps): JSX.Element {
  const mapRef = useRef<HTMLDivElement | null>(null);
  const mapInstance = useRef<L.Map | null>(null);
  const [sites] = useState<GisSite[]>(initialSites);
  const [selected, setSelected] = useState<GisSite | null>(initialSites[0] ?? null);

  useEffect(() => {
    if (!mapRef.current || mapInstance.current) {
      return;
    }

    const map = L.map(mapRef.current, {
      center: [40.73, -73.95],
      zoom: 10,
      zoomControl: true,
      scrollWheelZoom: false,
    });

    mapInstance.current = map;
    return () => {
      map.remove();
      mapInstance.current = null;
    };
  }, []);

  useEffect(() => {
    if (!mapInstance.current || sites.length === 0) {
      return;
    }

    const map = mapInstance.current;
    const layers: L.Layer[] = [];
    sites.forEach((site) => {
      const marker = L.circleMarker([site.lat, site.lng], {
        radius: 9,
        color: markerColor(site.kind),
        weight: 3,
        fillColor: markerColor(site.kind),
        fillOpacity: 0.75,
      }).addTo(map);
      marker.bindPopup(`<strong>${site.name}</strong><br />${site.notes}`);
      marker.on('click', () => setSelected(site));
      layers.push(marker);
    });

    if (sites.length > 0) {
      const group = L.featureGroup(layers);
      map.fitBounds(group.getBounds().pad(0.2));
    }

    return () => {
      layers.forEach((layer) => layer.remove());
    };
  }, [sites]);

  const selectedLabel = useMemo(() => (selected ? `${selected.name} · ${selected.kind}` : 'No site selected'), [selected]);

  return (
    <>
      <div className="card__header">
        <p className="eyebrow">GIS</p>
        <h2>Leaflet map and site registry</h2>
        <p className="lede">Sites come from Postgres. The browser gets Leaflet, and the map stays self-contained.</p>
      </div>
      <div className="card__body">
        <div ref={mapRef} className="gis-map" aria-label="Interactive site map" role="img" />
        <div className="gis-sidebar">
          <strong>{selectedLabel}</strong>
          <p>{selected?.notes ?? 'Select a marker to inspect a site.'}</p>
          <ul className="gis-list">
            {sites.map((site) => (
              <li key={site.id}>
                <button type="button" className="gis-list__button" onClick={() => setSelected(site)}>
                  <span>{site.name}</span>
                  <em>{site.kind}</em>
                </button>
              </li>
            ))}
          </ul>
        </div>
      </div>
    </>
  );
}
