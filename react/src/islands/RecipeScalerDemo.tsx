import { useMemo, useState } from 'react';
import type { RecipeProps } from '../types';
import { clamp } from '../shared';

function scaleAmount(amount: number, baseServings: number, targetServings: number): number {
  return (amount / baseServings) * targetServings;
}

export function RecipeScalerDemo(props: RecipeProps): JSX.Element {
  const [servings, setServings] = useState(props.target_servings);

  const scaled = useMemo(
    () =>
      props.ingredients.map((ingredient) => ({
        ...ingredient,
        scaledAmount: scaleAmount(ingredient.amount, props.servings, servings),
      })),
    [props.ingredients, props.servings, servings],
  );

  return (
    <>
      <div className="card__header">
        <p className="eyebrow">Recipe scaler</p>
        <h2>Adjust ingredient quantities instantly</h2>
        <p className="lede">The math runs in the client, but the data model and labels are server-rendered.</p>
      </div>
      <div className="card__body">
        <div className="recipe-meta">
          <strong>{props.name}</strong>
          <span>Base servings: {props.servings}</span>
        </div>
        <label className="field">
          <span>Target servings: {servings}</span>
          <input
            type="range"
            min={1}
            max={16}
            value={servings}
            onChange={(event) => setServings(clamp(Number(event.target.value), 1, 16))}
          />
        </label>
        <div className="recipe-list">
          {scaled.map((ingredient) => (
            <article className="recipe-item" key={ingredient.name}>
              <strong>{ingredient.name}</strong>
              <span>
                {ingredient.scaledAmount.toFixed(1)} {ingredient.unit}
              </span>
            </article>
          ))}
        </div>
      </div>
    </>
  );
}

