panel.plugin("nextmove/blocks", {
  blocks: {
    header: {
      data() {
        return {
          siteTitle: "NEXT MOVE",
          logoUrl: null,
          menuItems: []
        };
      },
      async created() {
        try {
          const data = await this.$api.get("nextmove/header");
          this.siteTitle = data.siteTitle || "NEXT MOVE";
          this.logoUrl = data.logoUrl || null;
          this.menuItems = data.menuItems || [];
        } catch (e) {
          // fallback to defaults
        }
      },
      template: `
        <div class="k-block-type-nm-header" @click="open">
          <div class="k-block-type-nm-header-logo">
            <span
              v-if="logoUrl"
              class="k-block-type-nm-header-logo-mask"
              :style="{ '--logo-url': 'url(' + logoUrl + ')' }"
            >
              <img :src="logoUrl" :alt="siteTitle" />
            </span>
            <span v-else class="k-block-type-nm-header-logo-fallback">
              {{ siteTitle }}
            </span>
          </div>
          <nav v-if="menuItems.length" class="k-block-type-nm-header-menu">
            <span
              v-for="(itemLabel, idx) in menuItems"
              :key="idx"
              class="k-block-type-nm-header-item"
            >
              {{ itemLabel }}
            </span>
          </nav>
        </div>
      `
    },

    breadcrumb: {
      computed: {
        backText() {
          return this.content.backLabel || "HOME";
        },
        middleText() {
          return this.content.middleLabel || "";
        },
        thirdText() {
          return this.content.thirdLabel || "";
        },
        currentText() {
          return this.content.currentLabel || (this.$panel && this.$panel.view && this.$panel.view.title) || "PAGINA CORRENTE";
        }
      },
      template: `
        <div class="k-block-type-nm-breadcrumb" @click="open">
          <span class="k-block-type-nm-breadcrumb-back">{{ backText }}</span>
          <span class="k-block-type-nm-breadcrumb-arrow">→</span>
          <template v-if="middleText">
            <span class="k-block-type-nm-breadcrumb-back">{{ middleText }}</span>
            <span class="k-block-type-nm-breadcrumb-arrow">→</span>
          </template>
          <template v-if="thirdText">
            <span class="k-block-type-nm-breadcrumb-back">{{ thirdText }}</span>
            <span class="k-block-type-nm-breadcrumb-arrow">→</span>
          </template>
          <span class="k-block-type-nm-breadcrumb-current">{{ currentText }}</span>
        </div>
      `
    },

    "striscia-viola-gradiente": {
      template: `
        <div class="k-block-type-nm-purple-gradient-strip" @click="open"></div>
      `
    },

    hero: {
      computed: {
        videoUrl() {
          const vid = this.content.video && this.content.video[0];
          return vid ? vid.url : null;
        },
        imageUrl() {
          const img = this.content.image && this.content.image[0];
          return img ? img.url : null;
        },
        hasMedia() {
          return !!(this.videoUrl || this.imageUrl);
        },
        titleText() {
          return this.content.title || "DEATHMATCH";
        },
        dateText() {
          return this.content.date || "";
        },
        titleColorClass() {
          return "is-title-" + (this.content.titleColor || "white");
        },
        metaPreviewLines() {
          const lines = [];
          const showSel = this.content.showSelectionsDate ?? this.content.showselectionsdate;
          if (showSel === true || showSel === "true") {
            lines.push("Selezioni: (data automatica da Deathmatch)");
          }
          const rawMeta = this.content.metaLines || this.content.metalines || "";
          if (rawMeta) {
            rawMeta.split(/\r?\n/).forEach((l) => {
              if (l.trim()) lines.push(l.trim());
            });
          }
          return lines;
        }
      },
      template: `
        <div
          class="k-block-type-nm-hero"
          :class="[{ 'is-has-image': hasMedia }, titleColorClass]"
          :style="!videoUrl && imageUrl ? { backgroundImage: 'url(' + imageUrl + ')' } : {}"
          @click="open"
        >
          <video
            v-if="videoUrl"
            class="k-block-type-nm-hero-video"
            :src="videoUrl"
            :poster="imageUrl || undefined"
            autoplay
            muted
            loop
            playsinline
          />
          <div class="k-block-type-nm-hero-titles">
            <div v-if="metaPreviewLines.length" class="k-block-type-nm-hero-meta">
              <div v-for="(line, idx) in metaPreviewLines" :key="idx">{{ line }}</div>
            </div>
            <div class="k-block-type-nm-hero-title">{{ titleText }}</div>
            <div v-if="dateText" class="k-block-type-nm-hero-title">{{ dateText }}</div>
          </div>
        </div>
      `
    },

    "striscia-viola": {
      template: `
        <div class="k-block-type-nm-purple-strip" @click="open"></div>
      `
    },

    "testo-con-immagine": {
      computed: {
        imageUrl() {
          const img = this.content.image && this.content.image[0];
          return img ? img.url : null;
        },
        textPreview() {
          const raw = this.content.text || "Inserisci il testo...";
          const escaped = raw
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;");
          return escaped.replace(/\*\*(.+?)\*\*/g, "<strong>$1</strong>");
        }
      },
      template: `
        <div class="k-block-type-nm-text-image" @click="open">
          <div class="k-block-type-nm-text-image-text" v-html="textPreview" />
          <div
            class="k-block-type-nm-text-image-media"
            :style="imageUrl ? { backgroundImage: 'url(' + imageUrl + ')' } : {}"
          />
        </div>
      `
    },

    "classifica": {
      computed: {
        subtitleText() {
          return this.content.subtitle || "CLASSIFICA ULTIMO TORNEO";
        },
        dateText() {
          return this.content.date || "";
        },
        topCount() {
          const n = Number(this.content.topRows);
          return Number.isFinite(n) && this.content.topRows !== "" && this.content.topRows !== undefined ? n : 3;
        },
        previewRows() {
          const rows = Array.isArray(this.content.rows) && this.content.rows.length
            ? this.content.rows
            : Array.from({ length: 10 }, (_, idx) => ({
                rank: String(idx + 1),
                player: "nome player",
                kill: "00",
                death: "00",
                kd: "0.00",
                win: "0"
              }));
          return rows;
        }
      },
      template: `
        <div class="k-block-type-nm-classifica" @click="open">
          <div class="k-block-type-nm-classifica-head">
            <div class="k-block-type-nm-classifica-top-row">
              <div class="k-block-type-nm-classifica-subtitle">{{ subtitleText }}</div>
              <span v-if="content.ctaLabel" class="k-block-type-nm-scopri-btn is-mini">
                <span class="k-block-type-nm-scopri-label">{{ content.ctaLabel }}</span>
                <span class="k-block-type-nm-scopri-arrow">→</span>
              </span>
            </div>
            <div v-if="dateText" class="k-block-type-nm-classifica-date">{{ dateText }}</div>
          </div>
          <div class="k-block-type-nm-classifica-rows">
            <div
              v-for="(row, idx) in previewRows"
              :key="idx"
              class="k-block-type-nm-classifica-row"
              :class="idx < topCount ? 'is-top' : 'is-rest'"
            >
              <span class="is-rank">{{ row.rank || (idx + 1) }}</span>
              <span class="is-player">{{ row.player || "nome player" }}</span>
              <span>{{ row.kill || "00" }}</span>
              <span>{{ row.death || "00" }}</span>
              <span>{{ row.kd || "0.00" }}</span>
              <span>{{ row.win || "0" }}</span>
            </div>
          </div>
        </div>
      `
    },

    "tabella-match": {
      computed: {
        subtitleText() {
          return this.content.subtitle || "TABELLA MATCH";
        },
        previewItems() {
          const items = Array.isArray(this.content.items) && this.content.items.length
            ? this.content.items
            : Array.from({ length: 4 }, () => ({ date: "02/12/2026", image: [] }));
          return items;
        }
      },
      methods: {
        getImageUrl(item) {
          const img = item.image && item.image[0];
          return img ? img.url : null;
        },
        formatText(text) {
          if (!text) return "";
          return text
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/\*\*(.+?)\*\*/g, "<strong>$1</strong>");
        }
      },
      template: `
        <div class="k-block-type-nm-match-grid" @click="open">
          <div class="k-block-type-nm-match-grid-subtitle">{{ subtitleText }}</div>
          <div class="k-block-type-nm-match-grid-cols">
            <div
              v-for="(item, idx) in previewItems"
              :key="idx"
              class="k-block-type-nm-match-grid-item"
              :class="'is-' + (item.theme || 'gray')"
            >
              <div class="k-block-type-nm-match-grid-date">{{ item.date || "17/12" }}</div>
              <div
                class="k-block-type-nm-match-grid-box"
                :style="getImageUrl(item) ? { backgroundImage: 'url(' + getImageUrl(item) + ')' } : {}"
              >
                <div v-if="item.heading" class="k-block-type-nm-match-grid-heading">{{ item.heading }}</div>
                <div v-if="item.text" class="k-block-type-nm-match-grid-text" v-html="formatText(item.text)" />
              </div>
            </div>
          </div>
        </div>
      `
    },

    "griglia-box": {
      data() {
        return {
          liveAwards: [],
          metricWinners: {},
          metricOptions: [
            { value: "kill", label: "Player con più Kill" },
            { value: "death", label: "Player con più Death" },
            { value: "kd", label: "Player con miglior K/D" },
            { value: "score", label: "Player con Best Score più alto" },
            { value: "meleKill", label: "Player con più Mele Kill" },
            { value: "avgLife", label: "Player con Avg. Life più alta" },
            { value: "streak", label: "Player con Streak più alta" },
            { value: "damage", label: "Player con più Damage" },
            { value: "acc", label: "Player con miglior Acc." },
            { value: "critAcc", label: "Player con miglior Crit. Acc" },
            { value: "win", label: "Player con più Win" },
            { value: "manual", label: "Personalizzato" }
          ]
        };
      },
      async created() {
        try {
          const data = await this.$api.get("nextmove/riconoscimenti");
          if (data && Array.isArray(data.awards)) {
            this.liveAwards = data.awards;
          }
          if (data && data.metricWinners) {
            this.metricWinners = data.metricWinners;
          }
        } catch (e) {
          // fallback
        }
      },
      computed: {
        subtitleText() {
          return this.content.subtitle || "RICONOSCIMENTI";
        },
        excludedList() {
          const raw = this.content.excludedriconoscimenti !== undefined
            ? this.content.excludedriconoscimenti
            : this.content.excludedRiconoscimenti;
          if (Array.isArray(raw)) return raw.map((s) => String(s).trim()).filter(Boolean);
          if (typeof raw === "string") return raw.split(",").map((s) => s.trim()).filter(Boolean);
          return [];
        },
        previewItems() {
          const items = Array.isArray(this.content.items) ? this.content.items : [];
          const cards = [];
          const includedSlugs = new Set();
          const labelFor = (m) => {
            const found = this.metricOptions.find((o) => o.value === m);
            return found ? found.label : "";
          };

          items.forEach((item, index) => {
            let linked = null;
            if (Array.isArray(item.award) && item.award.length > 0) {
              const first = item.award[0];
              const refId = typeof first === "string" ? first : (first && (first.id || first.slug || ""));
              linked = this.liveAwards.find((a) => a.id === refId || a.slug === refId || ("riconoscimenti/" + a.slug) === refId);
            }
            const metric = item.metric || (linked ? linked.metric : "kill");
            const img = item.image && item.image[0];
            const imageUrl = (img ? img.url : null) || (linked ? linked.imageUrl : null);

            if (linked) {
              includedSlugs.add(linked.slug);
            }

            if (metric && metric !== "manual" && labelFor(metric)) {
              cards.push({
                title: this.metricWinners[metric] || (linked ? linked.title : "PLAYER"),
                caption: item.caption || labelFor(metric),
                metric: metric,
                imageUrl: imageUrl,
                source: "item",
                itemIndex: index,
                slug: linked ? linked.slug : null,
                awardId: linked ? linked.id : null
              });
            } else {
              cards.push({
                title: item.title || (linked ? linked.title : "BABA YAGA"),
                caption: item.caption || (linked ? linked.caption : "Player con più kill"),
                metric: "manual",
                imageUrl: imageUrl,
                source: "item",
                itemIndex: index,
                slug: linked ? linked.slug : null,
                awardId: linked ? linked.id : null
              });
            }
          });

          const autoAwards = this.content.autoriconoscimenti !== false && this.content.autoRiconoscimenti !== false;
          if (autoAwards) {
            this.liveAwards.forEach((a) => {
              if (!includedSlugs.has(a.slug) && !this.excludedList.includes(a.slug)) {
                cards.push({
                  title: a.title || "BABA YAGA",
                  caption: a.caption || "Player con più kill",
                  metric: a.metric || "kill",
                  imageUrl: a.imageUrl || null,
                  source: "auto",
                  itemIndex: -1,
                  slug: a.slug,
                  awardId: a.id
                });
              }
            });
          }

          return cards;
        }
      },
      methods: {
        addItem() {
          const nextItems = Array.isArray(this.content.items) ? this.content.items.slice() : [];
          nextItems.push({
            metric: "kill",
            award: [],
            image: [],
            title: "BABA YAGA",
            caption: ""
          });
          this.update({ items: nextItems });
        },
        changeMetric(card, newMetric) {
          const nextItems = Array.isArray(this.content.items) ? this.content.items.slice() : [];
          const patch = {};
          if (card.source === "item" && card.itemIndex >= 0 && nextItems[card.itemIndex]) {
            nextItems[card.itemIndex] = Object.assign({}, nextItems[card.itemIndex], {
              metric: newMetric,
              caption: ""
            });
            patch.items = nextItems;
          } else if (card.source === "auto") {
            nextItems.push({
              metric: newMetric,
              award: card.awardId ? [card.awardId] : [],
              image: [],
              title: card.title || "BABA YAGA",
              caption: ""
            });
            patch.items = nextItems;
            if (card.slug) {
              const nextExcluded = this.excludedList.slice();
              if (!nextExcluded.includes(card.slug)) {
                nextExcluded.push(card.slug);
              }
              patch.excludedriconoscimenti = nextExcluded;
            }
          }
          this.update(patch);
        },
        removeItem(card) {
          const patch = {};
          if (card.source === "item" && card.itemIndex >= 0) {
            const nextItems = Array.isArray(this.content.items) ? this.content.items.slice() : [];
            nextItems.splice(card.itemIndex, 1);
            patch.items = nextItems;
          }
          if (card.slug) {
            const nextExcluded = this.excludedList.slice();
            if (!nextExcluded.includes(card.slug)) {
              nextExcluded.push(card.slug);
            }
            patch.excludedriconoscimenti = nextExcluded;
          }
          this.update(patch);
        }
      },
      template: `
        <div class="k-block-type-nm-match-grid" @click="open">
          <div class="k-block-type-nm-match-grid-subtitle">{{ subtitleText }}</div>
          <div class="k-block-type-nm-match-grid-cols">
            <div v-for="(item, idx) in previewItems" :key="idx" class="k-block-type-nm-award-box">
              <button
                type="button"
                class="k-block-type-nm-archive-remove"
                title="Elimina questo riconoscimento"
                @click.stop="removeItem(item)"
              >×</button>
              <div
                class="k-block-type-nm-award-media"
                :style="item.imageUrl ? { backgroundImage: 'url(' + item.imageUrl + ')' } : {}"
              />
              <div class="k-block-type-nm-award-title">{{ item.title || "BABA YAGA" }}</div>
              <select
                class="k-block-type-nm-award-select"
                :value="item.metric"
                @click.stop
                @change="changeMetric(item, $event.target.value)"
              >
                <option v-for="opt in metricOptions" :key="opt.value" :value="opt.value">
                  {{ opt.label }}
                </option>
              </select>
            </div>
            <button
              type="button"
              class="k-block-type-nm-award-box k-block-type-nm-award-add"
              title="Aggiungi un box riconoscimento"
              @click.stop="addItem"
            >
              <span class="k-block-type-nm-archive-plus">+</span>
            </button>
          </div>
        </div>
      `
    },

    "archivio-tornei": {
      data() {
        return {
          liveTiles: []
        };
      },
      async created() {
        try {
          const data = await this.$api.get("nextmove/tornei");
          if (data && Array.isArray(data.tiles)) {
            this.liveTiles = data.tiles;
          }
        } catch (e) {
          // fallback to defaults
        }
      },
      computed: {
        excludedList() {
          const raw = this.content.excludedtornei !== undefined
            ? this.content.excludedtornei
            : this.content.excludedTornei;
          if (Array.isArray(raw)) return raw.map((s) => String(s).trim()).filter(Boolean);
          if (typeof raw === "string") return raw.split(",").map((s) => s.trim()).filter(Boolean);
          return [];
        },
        previewTiles() {
          const items = Array.isArray(this.content.items) ? this.content.items : [];
          const tiles = [];
          const includedSlugs = new Set();

          items.forEach((item, index) => {
            let linked = null;
            if (Array.isArray(item.torneo) && item.torneo.length > 0) {
              const first = item.torneo[0];
              const refId = typeof first === "string" ? first : (first && (first.id || first.slug || ""));
              linked = this.liveTiles.find((t) => t.id === refId || t.slug === refId || ("tornei/" + t.slug) === refId);
            }
            if (linked) {
              includedSlugs.add(linked.slug);
              tiles.push({
                month: linked.month || "MTH",
                year: linked.year || "0000",
                source: "item",
                itemIndex: index,
                slug: linked.slug
              });
            } else {
              tiles.push({
                month: (item.month || "MTH").toUpperCase(),
                year: item.year || "0000",
                source: "item",
                itemIndex: index,
                slug: null
              });
            }
          });

          const autoTornei = this.content.autotornei !== false && this.content.autoTornei !== false;
          if (autoTornei) {
            this.liveTiles.forEach((t) => {
              if (!includedSlugs.has(t.slug) && !this.excludedList.includes(t.slug)) {
                tiles.push({
                  month: t.month || "MTH",
                  year: t.year || "0000",
                  source: "auto",
                  itemIndex: -1,
                  slug: t.slug
                });
              }
            });
          }

          return tiles;
        }
      },
      methods: {
        addTile() {
          const nextItems = Array.isArray(this.content.items) ? this.content.items.slice() : [];
          nextItems.push({
            torneo: [],
            month: "MTH",
            year: "0000",
            link: ""
          });
          this.update({ items: nextItems });
        },
        removeTile(tile) {
          const patch = {};
          if (tile.source === "item" && tile.itemIndex >= 0) {
            const nextItems = Array.isArray(this.content.items) ? this.content.items.slice() : [];
            nextItems.splice(tile.itemIndex, 1);
            patch.items = nextItems;
          }
          if (tile.slug) {
            const nextExcluded = this.excludedList.slice();
            if (!nextExcluded.includes(tile.slug)) {
              nextExcluded.push(tile.slug);
            }
            patch.excludedtornei = nextExcluded;
          }
          this.update(patch);
        }
      },
      template: `
        <div class="k-block-type-nm-archive-grid" @click="open">
          <div class="k-block-type-nm-archive-cols">
            <div v-for="(tile, idx) in previewTiles" :key="idx" class="k-block-type-nm-archive-tile">
              <button
                type="button"
                class="k-block-type-nm-archive-remove"
                title="Elimina questo quadrato"
                @click.stop="removeTile(tile)"
              >×</button>
              <div class="k-block-type-nm-archive-month">{{ tile.month || "MTH" }}</div>
              <div class="k-block-type-nm-archive-year">{{ tile.year || "0000" }}</div>
            </div>
            <button
              type="button"
              class="k-block-type-nm-archive-tile k-block-type-nm-archive-add"
              title="Aggiungi un quadrato"
              @click.stop="addTile"
            >
              <span class="k-block-type-nm-archive-plus">+</span>
            </button>
          </div>
        </div>
      `
    },

    "risma-griglia": {
      computed: {
        img1Url() {
          const img = this.content.image1 && this.content.image1[0];
          return img ? img.url : null;
        },
        img2Url() {
          const img = this.content.image2 && this.content.image2[0];
          return img ? img.url : null;
        }
      },
      template: `
        <div class="k-block-type-nm-risma-grid" @click="open">
          <div class="k-block-type-nm-risma-layout">
            <div class="k-block-type-nm-risma-col">
              <div class="k-block-type-nm-four-cols-heading">{{ content.col1Heading || "Risma" }}</div>
              <div class="k-block-type-nm-four-cols-text">{{ content.col1Text || "" }}</div>
            </div>
            <div class="k-block-type-nm-risma-col">
              <div class="k-block-type-nm-four-cols-heading">{{ content.col2Heading || "Incontri" }}</div>
              <div class="k-block-type-nm-four-cols-text">{{ content.col2Text || "" }}</div>
            </div>
            <div
              class="k-block-type-nm-risma-media"
              :style="img1Url ? { backgroundImage: 'url(' + img1Url + ')' } : {}"
            />
            <div
              class="k-block-type-nm-risma-media"
              :style="img2Url ? { backgroundImage: 'url(' + img2Url + ')' } : {}"
            />
            <div class="k-block-type-nm-risma-col">
              <div class="k-block-type-nm-four-cols-heading">{{ content.col3Heading || "Mostre" }}</div>
              <div class="k-block-type-nm-four-cols-text">{{ content.col3Text || "" }}</div>
            </div>
            <div class="k-block-type-nm-risma-col">
              <div class="k-block-type-nm-four-cols-heading">{{ content.col4Heading || "Workshop" }}</div>
              <div class="k-block-type-nm-four-cols-text">{{ content.col4Text || "" }}</div>
            </div>
          </div>
        </div>
      `
    },

    "risma-vetrina": {
      computed: {
        headingText() {
          return this.content.heading || "";
        },
        bgClass() {
          return "is-" + (this.content.background || "purple-light");
        },
        previewCards() {
          return Array.isArray(this.content.items) && this.content.items.length
            ? this.content.items
            : Array.from({ length: 4 }, () => ({
                image: [],
                title: "Titolo evento",
                detail: "Tipologia / Ospite",
                date: "11/02/2027"
              }));
        }
      },
      methods: {
        getImageUrl(item) {
          const img = item.image && item.image[0];
          return img ? img.url : null;
        }
      },
      template: `
        <div class="k-block-type-nm-vetrina" :class="bgClass" @click="open">
          <div v-if="headingText || content.ctaLabel" class="k-block-type-nm-classifica-top-row" style="margin-bottom: 10px;">
            <div v-if="headingText" class="k-block-type-nm-vetrina-heading">{{ headingText }}</div>
            <span v-if="content.ctaLabel" class="k-block-type-nm-scopri-btn is-mini">
              <span class="k-block-type-nm-scopri-label">{{ content.ctaLabel }}</span>
              <span class="k-block-type-nm-scopri-arrow">→</span>
            </span>
          </div>
          <div class="k-block-type-nm-vetrina-grid">
            <div v-for="(card, idx) in previewCards" :key="idx" class="k-block-type-nm-vetrina-card">
              <div class="k-block-type-nm-vetrina-poster" :class="idx % 2 === 0 ? 'is-purple' : 'is-green'">
                <div
                  class="k-block-type-nm-vetrina-poster-inner"
                  :style="getImageUrl(card) ? { backgroundImage: 'url(' + getImageUrl(card) + ')' } : {}"
                />
              </div>
              <div class="k-block-type-nm-vetrina-title">{{ card.title || "Titolo evento" }}</div>
              <div v-if="card.detail" class="k-block-type-nm-vetrina-detail">{{ card.detail }}</div>
              <div v-if="card.date" class="k-block-type-nm-vetrina-date">{{ card.date }}</div>
            </div>
          </div>
        </div>
      `
    },

    "risma-bookshop": {
      computed: {
        headingText() {
          return this.content.heading || "Bookshop";
        },
        bgClass() {
          return "is-" + (this.content.background || "green-light");
        },
        previewCards() {
          return Array.isArray(this.content.items) && this.content.items.length
            ? this.content.items
            : Array.from({ length: 6 }, () => ({
                image: [],
                author: "Autore",
                bookTitle: "Titolo del libro",
                price: "€ 20,00"
              }));
        }
      },
      methods: {
        getImageUrl(item) {
          const img = item.image && item.image[0];
          return img ? img.url : null;
        }
      },
      template: `
        <div class="k-block-type-nm-vetrina" :class="bgClass" @click="open">
          <div v-if="headingText || content.ctaLabel" class="k-block-type-nm-classifica-top-row" style="margin-bottom: 10px;">
            <div v-if="headingText" class="k-block-type-nm-vetrina-heading">{{ headingText }}</div>
            <span v-if="content.ctaLabel" class="k-block-type-nm-scopri-btn is-mini">
              <span class="k-block-type-nm-scopri-label">{{ content.ctaLabel }}</span>
              <span class="k-block-type-nm-scopri-arrow">→</span>
            </span>
          </div>
          <div class="k-block-type-nm-bookshop-grid">
            <div v-for="(card, idx) in previewCards" :key="idx" class="k-block-type-nm-vetrina-card">
              <div class="k-block-type-nm-bookshop-frame">
                <div
                  class="k-block-type-nm-vetrina-poster-inner"
                  :style="getImageUrl(card) ? { backgroundImage: 'url(' + getImageUrl(card) + ')' } : {}"
                />
              </div>
              <div class="k-block-type-nm-vetrina-title">{{ card.author || "Autore" }}</div>
              <div v-if="card.bookTitle" class="k-block-type-nm-vetrina-detail">{{ card.bookTitle }}</div>
              <div v-if="card.price" class="k-block-type-nm-vetrina-date">{{ card.price }}</div>
            </div>
          </div>
        </div>
      `
    },

    "risma-negozio": {
      computed: {
        headingText() {
          return this.content.heading || "Negozio";
        },
        bgClass() {
          return "is-" + (this.content.background || "purple-light");
        },
        previewCards() {
          return Array.isArray(this.content.items) && this.content.items.length
            ? this.content.items
            : Array.from({ length: 4 }, () => ({
                image: [],
                author: "Autore",
                objectName: "Nome oggetto",
                price: "€ 25,00"
              }));
        }
      },
      methods: {
        getImageUrl(item) {
          const img = item.image && item.image[0];
          return img ? img.url : null;
        }
      },
      template: `
        <div class="k-block-type-nm-vetrina" :class="bgClass" @click="open">
          <div v-if="headingText || content.ctaLabel" class="k-block-type-nm-classifica-top-row" style="margin-bottom: 10px;">
            <div v-if="headingText" class="k-block-type-nm-vetrina-heading">{{ headingText }}</div>
            <span v-if="content.ctaLabel" class="k-block-type-nm-scopri-btn is-mini">
              <span class="k-block-type-nm-scopri-label">{{ content.ctaLabel }}</span>
              <span class="k-block-type-nm-scopri-arrow">→</span>
            </span>
          </div>
          <div class="k-block-type-nm-vetrina-grid">
            <div v-for="(card, idx) in previewCards" :key="idx" class="k-block-type-nm-vetrina-card">
              <div class="k-block-type-nm-negozio-frame">
                <div
                  class="k-block-type-nm-vetrina-poster-inner"
                  :style="getImageUrl(card) ? { backgroundImage: 'url(' + getImageUrl(card) + ')' } : {}"
                />
              </div>
              <div class="k-block-type-nm-vetrina-title">{{ card.author || "Autore" }}</div>
              <div v-if="card.objectName" class="k-block-type-nm-vetrina-detail">{{ card.objectName }}</div>
              <div v-if="card.price" class="k-block-type-nm-vetrina-date">{{ card.price }}</div>
            </div>
          </div>
        </div>
      `
    },

    "eventi-archivio": {
      computed: {
        headingText() {
          return this.content.heading || "EVENTI";
        },
        tagList() {
          const raw = this.content.tags || "INCONTRI, MOSTRE, WORKSHOP";
          return raw.split(",").map((t) => t.trim().toUpperCase()).filter(Boolean);
        },
        previewCards() {
          return Array.isArray(this.content.items) && this.content.items.length
            ? this.content.items
            : Array.from({ length: 4 }, () => ({
                image: [],
                title: "Titolo evento",
                detail: "Tipologia / Ospite",
                date: "11/02/2027"
              }));
        }
      },
      methods: {
        getImageUrl(item) {
          const img = item.image && item.image[0];
          return img ? img.url : null;
        }
      },
      template: `
        <div class="k-block-type-nm-vetrina is-white" @click="open">
          <div class="k-block-type-nm-eventi-heading">{{ headingText }}</div>
          <div class="k-block-type-nm-eventi-tags">
            <span v-for="(tag, idx) in tagList" :key="idx" class="k-block-type-nm-eventi-tag">{{ tag }}</span>
          </div>
          <div class="k-block-type-nm-vetrina-grid">
            <div v-for="(card, idx) in previewCards" :key="idx" class="k-block-type-nm-vetrina-card">
              <div class="k-block-type-nm-vetrina-poster" :class="idx % 2 === 0 ? 'is-purple' : 'is-green'">
                <div
                  class="k-block-type-nm-vetrina-poster-inner"
                  :style="getImageUrl(card) ? { backgroundImage: 'url(' + getImageUrl(card) + ')' } : {}"
                />
              </div>
              <div class="k-block-type-nm-vetrina-title">{{ card.title || "Titolo evento" }}</div>
              <div v-if="card.detail" class="k-block-type-nm-vetrina-detail">{{ card.detail }}</div>
              <div v-if="card.date" class="k-block-type-nm-vetrina-date">{{ card.date }}</div>
            </div>
          </div>
        </div>
      `
    },

    "bookshop-archivio": {
      computed: {
        tagList() {
          const raw = this.content.tags || "ARCHITETTURA, ARTE, DESIGN, LETTERATURA";
          return raw.split(",").map((s) => s.trim()).filter(Boolean);
        },
        previewCards() {
          return Array.isArray(this.content.items) && this.content.items.length
            ? this.content.items
            : Array.from({ length: 12 }, () => ({
                author: "Autore",
                bookTitle: "Titolo del libro",
                price: "€ 20,00"
              }));
        }
      },
      methods: {
        getImageUrl(item) {
          return item && item.image && item.image[0] ? item.image[0].url : null;
        }
      },
      template: `
        <div class="k-block-type-nm-bookshop-archivio" @click="open">
          <div class="k-block-type-nm-eventi-heading">{{ content.heading || "EDICOLA 518" }}</div>
          <div v-if="content.subtitle" class="k-block-type-nm-bookshop-subtitle">{{ content.subtitle }}</div>
          <div class="k-block-type-nm-eventi-tags">
            <span v-for="(tag, idx) in tagList" :key="idx" class="k-block-type-nm-eventi-tag">{{ tag }}</span>
          </div>
          <div class="k-block-type-nm-bookshop-grid">
            <div v-for="(card, idx) in previewCards" :key="idx" class="k-block-type-nm-bookshop-card">
              <div class="k-block-type-nm-bookshop-frame">
                <div
                  class="k-block-type-nm-bookshop-cover"
                  :style="getImageUrl(card) ? { backgroundImage: 'url(' + getImageUrl(card) + ')' } : {}"
                />
              </div>
              <div class="k-block-type-nm-vetrina-title">{{ card.author || "Autore" }}</div>
              <div v-if="card.bookTitle" class="k-block-type-nm-vetrina-detail">{{ card.bookTitle }}</div>
              <div v-if="card.price" class="k-block-type-nm-vetrina-date">{{ card.price }}</div>
            </div>
          </div>
        </div>
      `
    },

    "negozio-archivio": {
      computed: {
        tagList() {
          const raw = this.content.tags || "ABBIGLIAMENTO, STAMPA, PRODOTTI";
          return raw.split(",").map((s) => s.trim()).filter(Boolean);
        },
        previewCards() {
          return Array.isArray(this.content.items) && this.content.items.length
            ? this.content.items
            : Array.from({ length: 12 }, () => ({
                author: "Autore",
                objectName: "Nome oggetto",
                price: "€ 25,00"
              }));
        }
      },
      methods: {
        getImageUrl(item) {
          return item && item.image && item.image[0] ? item.image[0].url : null;
        }
      },
      template: `
        <div class="k-block-type-nm-bookshop-archivio" @click="open">
          <div class="k-block-type-nm-eventi-heading">{{ content.heading || "NEGOZIO" }}</div>
          <div class="k-block-type-nm-eventi-tags">
            <span v-for="(tag, idx) in tagList" :key="idx" class="k-block-type-nm-eventi-tag">{{ tag }}</span>
          </div>
          <div class="k-block-type-nm-negozio-grid">
            <div v-for="(card, idx) in previewCards" :key="idx" class="k-block-type-nm-negozio-card">
              <div class="k-block-type-nm-negozio-frame">
                <div
                  class="k-block-type-nm-negozio-media"
                  :style="getImageUrl(card) ? { backgroundImage: 'url(' + getImageUrl(card) + ')' } : {}"
                />
              </div>
              <div class="k-block-type-nm-vetrina-title">{{ card.author || "Autore" }}</div>
              <div v-if="card.objectName" class="k-block-type-nm-vetrina-detail">{{ card.objectName }}</div>
              <div v-if="card.price" class="k-block-type-nm-vetrina-date">{{ card.price }}</div>
            </div>
          </div>
        </div>
      `
    },

    "titolo-testo": {
      computed: {
        variantClass() {
          return "is-" + (this.content.variant || "default");
        },
        formattedBody() {
          const raw = this.content.text || "Testo...";
          return raw
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/\*\*(.+?)\*\*/g, "<strong>$1</strong>")
            .replace(/\n/g, "<br>");
        }
      },
      template: `
        <div class="k-block-type-nm-title-text" :class="variantClass" @click="open">
          <div class="k-block-type-nm-title-text-heading">{{ content.heading || "Incontri" }}</div>
          <div class="k-block-type-nm-title-text-body" v-html="formattedBody" />
        </div>
      `
    },

    "colonne-testo": {
      computed: {
        previewCols() {
          return Array.isArray(this.content.columns) && this.content.columns.length
            ? this.content.columns
            : Array.from({ length: 4 }, (_, i) => ({ heading: "Colonna " + (i + 1), text: "" }));
        }
      },
      methods: {
        formatText(text) {
          if (!text) return "";
          return text
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/\*\*(.+?)\*\*/g, "<strong>$1</strong>");
        }
      },
      template: `
        <div class="k-block-type-nm-four-cols" @click="open">
          <div class="k-block-type-nm-four-cols-grid">
            <div v-for="(col, idx) in previewCols" :key="idx" class="k-block-type-nm-four-cols-item">
              <div class="k-block-type-nm-four-cols-heading" style="white-space: pre-line;">{{ col.heading || "Titolo" }}</div>
              <div v-if="col.text" class="k-block-type-nm-four-cols-text" v-html="formatText(col.text)" />
            </div>
          </div>
        </div>
      `
    },

    "scopri-di-piu": {
      computed: {
        labelText() {
          return this.content.label || "SCOPRI DI PIÙ";
        }
      },
      template: `
        <div class="k-block-type-nm-scopri-wrap" @click="open">
          <span class="k-block-type-nm-scopri-btn">
            <span class="k-block-type-nm-scopri-label">{{ labelText }}</span>
            <span class="k-block-type-nm-scopri-arrow">→</span>
          </span>
        </div>
      `
    },

    countdown: {
      computed: {
        ctaText() {
          return this.content.ctaLabel || this.content.ctalabel || "ISCRIVITI AL PROSSIMO DEATHMATCH";
        },
        sourceInfo() {
          const src = this.content.dateSource || this.content.datesource || "latest";
          const custom = this.content.customDate || this.content.customdate || "";
          return src === "custom" && custom ? custom : "Prossimo torneo (automatico)";
        }
      },
      template: `
        <div class="k-block-type-nm-countdown-wrap" @click="open">
          <div class="k-block-type-nm-countdown">
            <div class="k-block-type-nm-countdown-timer">20:17:03:59</div>
            <div class="k-block-type-nm-countdown-cta">{{ ctaText }}</div>
          </div>
          <div class="k-block-type-nm-countdown-meta">Fisso in alto a destra · {{ sourceInfo }}</div>
        </div>
      `
    },

    "cta-banner": {
      data() {
        return {
          siteTitle: "NEXT MOVE",
          logoUrl: null
        };
      },
      async created() {
        try {
          const data = await this.$api.get("nextmove/header");
          this.siteTitle = data.siteTitle || "NEXT MOVE";
          this.logoUrl = data.logoUrl || null;
        } catch (e) {
          // fallback to defaults
        }
      },
      computed: {
        collageSlots() {
          const imgs = Array.isArray(this.content.images) ? this.content.images : [];
          if (!imgs.length) return [];
          return Array.from({ length: 6 }, (_, i) => (imgs[i] && imgs[i].url ? imgs[i].url : null));
        },
        bgUrl() {
          const img = this.content.image && this.content.image[0];
          return img ? img.url : null;
        },
        purpleTint() {
          const raw = this.content.purpletint !== undefined ? this.content.purpletint : this.content.purpleTint;
          return raw !== false && raw !== "false";
        },
        buttonText() {
          return this.content.buttonLabel || this.content.buttonlabel || "ISCRIVITI AL PROSSIMO DEATHMATCH";
        }
      },
      template: `
        <div
          class="k-block-type-nm-cta-banner"
          :class="{ 'is-purple-tint': purpleTint && (collageSlots.length || bgUrl) }"
          :style="!collageSlots.length && bgUrl ? { backgroundImage: 'url(' + bgUrl + ')' } : {}"
          @click="open"
        >
          <div v-if="collageSlots.length" class="k-block-type-nm-cta-banner-collage">
            <div
              v-for="(slotUrl, idx) in collageSlots"
              :key="idx"
              class="k-block-type-nm-cta-banner-slot"
              :class="'is-slot-' + (idx + 1)"
            >
              <img v-if="slotUrl" :src="slotUrl" alt="" />
            </div>
          </div>
          <div class="k-block-type-nm-cta-banner-inner">
            <span
              v-if="logoUrl"
              class="k-block-type-nm-cta-banner-logo-mask"
              :style="{ '--logo-url': 'url(' + logoUrl + ')' }"
            >
              <img :src="logoUrl" :alt="siteTitle" />
            </span>
            <span v-else class="k-block-type-nm-cta-banner-logo-fallback">
              {{ siteTitle }}
            </span>
            <span class="k-block-type-nm-cta-banner-btn">
              {{ buttonText }}
            </span>
          </div>
        </div>
      `
    },

    "footer": {
      computed: {
        contactsTitle() {
          return this.content.contactsTitle || "Contatti";
        },
        phone() {
          return this.content.phone || "+378 0549 883 633";
        },
        email() {
          return this.content.email || "next.move.unirsm@gmail.com";
        },
        locationTitle() {
          return this.content.locationTitle || "Posizione";
        },
        addressLine1() {
          return this.content.addressLine1 || "Via Eugippo 6,";
        },
        addressLine2() {
          return this.content.addressLine2 || "Città di San Marino";
        },
        socialTitle() {
          return this.content.socialTitle || "Social";
        },
        socialLines() {
          const raw = this.content.socials || "IG → @next.move.unirsm\nFB → @Next Move Unirsm\nYT → @NextMoveUnirsm\nTT → @next.move.unirsm";
          return raw.split(/\r?\n/).map((l) => l.trim()).filter(Boolean);
        }
      },
      template: `
        <div class="k-block-type-nm-footer" @click="open">
          <div class="k-block-type-nm-footer-col">
            <span class="k-block-type-nm-footer-logo-mask">
              <img src="/assets/images/logo-footer.png" alt="NEXT MOVE" />
            </span>
          </div>
          <div class="k-block-type-nm-footer-col"></div>
          <div class="k-block-type-nm-footer-col">
            <div class="k-block-type-nm-footer-heading">{{ contactsTitle }}</div>
            <div class="k-block-type-nm-footer-line">{{ phone }}</div>
            <div class="k-block-type-nm-footer-line">{{ email }}</div>
          </div>
          <div class="k-block-type-nm-footer-col">
            <div class="k-block-type-nm-footer-heading">{{ locationTitle }}</div>
            <div class="k-block-type-nm-footer-line">{{ addressLine1 }}</div>
            <div class="k-block-type-nm-footer-line">{{ addressLine2 }}</div>
          </div>
          <div class="k-block-type-nm-footer-col">
            <div class="k-block-type-nm-footer-heading">{{ socialTitle }}</div>
            <div v-for="(line, idx) in socialLines" :key="idx" class="k-block-type-nm-footer-line">
              {{ line }}
            </div>
          </div>
        </div>
      `
    },

    "singolo-evento": {
      computed: {
        titleText() {
          return this.content.title || "TITOLO EVENTO";
        },
        imageUrl() {
          const img = this.content.image && this.content.image[0];
          return img ? img.url : null;
        },
        dateText() {
          return this.content.date || "11/02/2027";
        },
        formattedText() {
          const raw = this.content.text || "Descrizione evento...";
          const escaped = raw
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;");
          return escaped
            .replace(/\*\*(.+?)\*\*/g, "<strong>$1</strong>")
            .replace(/\n/g, "<br>");
        }
      },
      template: `
        <div class="k-block-type-nm-singolo-evento" @click="open">
          <div class="k-block-type-nm-singolo-evento-heading">{{ titleText }}</div>
          <div class="k-block-type-nm-singolo-evento-grid">
            <div class="k-block-type-nm-singolo-evento-poster">
              <div class="k-block-type-nm-singolo-evento-media">
                <img v-if="imageUrl" :src="imageUrl" alt="" />
              </div>
            </div>
            <div class="k-block-type-nm-singolo-evento-content">
              <div class="k-block-type-nm-singolo-evento-date">{{ dateText }}</div>
              <div class="k-block-type-nm-singolo-evento-body" v-html="formattedText" />
            </div>
          </div>
        </div>
      `
    },

    "singolo-libro": {
      computed: {
        authorText() {
          return this.content.author || "Autore";
        },
        titleText() {
          return this.content.title || "TITOLO LIBRO";
        },
        imageUrl() {
          const img = this.content.image && this.content.image[0];
          return img ? img.url : null;
        },
        formattedText() {
          const raw = this.content.text || "Descrizione libro...";
          return raw
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/\*\*(.+?)\*\*/g, "<strong>$1</strong>")
            .replace(/\n/g, "<br>");
        },
        tagText() {
          return (this.content.tag || "DESIGN").toUpperCase();
        }
      },
      template: `
        <div class="k-block-type-nm-singolo-libro" @click="open">
          <div class="k-block-type-nm-singolo-libro-author">{{ authorText }}</div>
          <div class="k-block-type-nm-singolo-evento-heading">{{ titleText }}</div>
          <div class="k-block-type-nm-singolo-libro-grid">
            <div class="k-block-type-nm-singolo-libro-frame">
              <div class="k-block-type-nm-singolo-libro-cover">
                <img v-if="imageUrl" :src="imageUrl" alt="" />
              </div>
            </div>
            <div class="k-block-type-nm-singolo-libro-content">
              <div>
                <div class="k-block-type-nm-singolo-evento-body" v-html="formattedText" />
                <span v-if="content.tag" class="k-block-type-nm-singolo-libro-tag">{{ tagText }}</span>
              </div>
              <div class="k-block-type-nm-singolo-libro-details">
                <div class="k-block-type-nm-singolo-libro-details-heading">{{ content.detailsHeading || "Dettagli prodotto" }}</div>
                <div class="k-block-type-nm-singolo-libro-details-grid">
                  <div>
                    <div v-if="content.publisher"><strong>Editore:</strong> {{ content.publisher }}</div>
                    <div v-if="content.language"><strong>Lingua:</strong> {{ content.language }}</div>
                  </div>
                  <div>
                    <div v-if="content.pages"><strong>Lunghezza stampa:</strong> {{ content.pages }}</div>
                    <div v-if="content.dimensions"><strong>Dimensioni:</strong> {{ content.dimensions }}</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      `
    },

    "singolo-oggetto": {
      computed: {
        authorText() {
          return this.content.author || "Autore";
        },
        titleText() {
          return this.content.title || "NOME OGGETTO";
        },
        imageUrl() {
          const img = this.content.image && this.content.image[0];
          return img ? img.url : null;
        },
        formattedText() {
          const raw = this.content.text || "Descrizione oggetto...";
          return raw
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/\*\*(.+?)\*\*/g, "<strong>$1</strong>")
            .replace(/\n/g, "<br>");
        },
        tagText() {
          return (this.content.tag || "PRODOTTI").toUpperCase();
        }
      },
      template: `
        <div class="k-block-type-nm-singolo-libro" @click="open">
          <div class="k-block-type-nm-singolo-libro-author">{{ authorText }}</div>
          <div class="k-block-type-nm-singolo-evento-heading">{{ titleText }}</div>
          <div class="k-block-type-nm-singolo-libro-grid">
            <div class="k-block-type-nm-singolo-libro-frame is-purple">
              <div class="k-block-type-nm-singolo-libro-cover">
                <img v-if="imageUrl" :src="imageUrl" alt="" />
              </div>
            </div>
            <div class="k-block-type-nm-singolo-libro-content">
              <div>
                <div class="k-block-type-nm-singolo-evento-body" v-html="formattedText" />
                <span v-if="content.tag" class="k-block-type-nm-singolo-libro-tag">{{ tagText }}</span>
              </div>
              <div class="k-block-type-nm-singolo-libro-details">
                <div class="k-block-type-nm-singolo-libro-details-heading">{{ content.detailsHeading || "Dettagli prodotto" }}</div>
                <div class="k-block-type-nm-singolo-libro-details-grid">
                  <div>
                    <div v-if="content.producer"><strong>Produttore:</strong> {{ content.producer }}</div>
                    <div v-if="content.dimensions"><strong>Dimensioni:</strong> {{ content.dimensions }}</div>
                  </div>
                  <div>
                    <div v-if="content.materials"><strong>Materiali:</strong> {{ content.materials }}</div>
                    <div v-if="content.weight"><strong>Peso:</strong> {{ content.weight }}</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      `
    },

    "about-contatti": {
      computed: {
        imageUrl() {
          const img = this.content.image && this.content.image[0];
          return img ? img.url : null;
        }
      },
      template: `
        <div class="k-block-type-nm-about-contatti" @click="open">
          <div class="k-block-type-nm-eventi-heading">{{ content.heading || "ABOUT" }}</div>
          <div class="k-block-type-nm-about-contatti-grid">
            <div class="k-block-type-nm-about-contatti-cell is-r1c1">
              <div class="k-block-type-nm-about-contatti-title">{{ content.col1Title || "Telefono" }}</div>
              <div class="k-block-type-nm-about-contatti-text">{{ content.col1Text || "+378 0549 883 633" }}</div>
            </div>
            <div class="k-block-type-nm-about-contatti-cell is-r1c2">
              <div class="k-block-type-nm-about-contatti-title">{{ content.col2Title || "E-mail" }}</div>
              <div class="k-block-type-nm-about-contatti-text">{{ content.col2Text || "next.move.unirsm@gmail.com" }}</div>
            </div>
            <div class="k-block-type-nm-about-contatti-media">
              <img v-if="imageUrl" :src="imageUrl" alt="" />
            </div>
            <div class="k-block-type-nm-about-contatti-cell is-r2c1">
              <div class="k-block-type-nm-about-contatti-title">{{ content.col3Title || "Social" }}</div>
              <div class="k-block-type-nm-about-contatti-text">{{ content.col3Text || "" }}</div>
            </div>
            <div class="k-block-type-nm-about-contatti-cell is-r2c2">
              <div class="k-block-type-nm-about-contatti-title">{{ content.col4Title || "Posizione" }}</div>
              <div class="k-block-type-nm-about-contatti-text">{{ content.col4Text || "" }}</div>
            </div>
          </div>
        </div>
      `
    },

    "about-nextmove": {
      methods: {
        formatBody(raw) {
          const text = raw || "";
          return text
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/\*\*(.+?)\*\*/g, "<strong>$1</strong>")
            .replace(/\n/g, "<br>");
        }
      },
      template: `
        <div class="k-block-type-nm-about-nextmove" @click="open">
          <div class="k-block-type-nm-about-nextmove-grid">
            <div class="k-block-type-nm-about-nextmove-logo">
              <img src="/assets/images/logo-next.svg" alt="NEXT" />
            </div>
            <div class="k-block-type-nm-about-contatti-cell">
              <div class="k-block-type-nm-about-contatti-title">{{ content.col1Title || "Il progetto" }}</div>
              <div class="k-block-type-nm-about-contatti-text" v-html="formatBody(content.col1Text)" />
            </div>
            <div class="k-block-type-nm-about-contatti-cell">
              <div class="k-block-type-nm-about-contatti-title">{{ content.col2Title || "Il nostro obiettivo" }}</div>
              <div class="k-block-type-nm-about-contatti-text" v-html="formatBody(content.col2Text)" />
            </div>
            <div class="k-block-type-nm-about-contatti-cell">
              <div class="k-block-type-nm-about-contatti-title">{{ content.col3Title || "Selezioni" }}</div>
              <div class="k-block-type-nm-about-contatti-text" v-html="formatBody(content.col3Text)" />
            </div>
            <div class="k-block-type-nm-about-contatti-cell">
              <div class="k-block-type-nm-about-contatti-title">{{ content.col4Title || "Deathmatch" }}</div>
              <div class="k-block-type-nm-about-contatti-text" v-html="formatBody(content.col4Text)" />
            </div>
            <div class="k-block-type-nm-about-nextmove-logo">
              <img src="/assets/images/logo-move.svg" alt="MOVE" />
            </div>
          </div>
        </div>
      `
    },

    "griglia-testi": {
      computed: {
        bgClass() {
          return "is-" + (this.content.background || "purple-light");
        },
        cards() {
          const items = Array.isArray(this.content.items) && this.content.items.length
            ? this.content.items
            : [
                { title: "Titolo", text: "Lorem ipsum dolor sit amet..." },
                { title: "Titolo", text: "Lorem ipsum dolor sit amet..." },
                { title: "Titolo", text: "Lorem ipsum dolor sit amet..." },
                { title: "Titolo", text: "Lorem ipsum dolor sit amet..." }
              ];
          return items.map((item) => {
            const raw = item.text || "";
            const escaped = raw
              .replace(/&/g, "&amp;")
              .replace(/</g, "&lt;")
              .replace(/>/g, "&gt;");
            return {
              title: item.title || "Titolo",
              html: escaped
                .replace(/\*\*(.+?)\*\*/g, "<strong>$1</strong>")
                .replace(/\n/g, "<br>")
            };
          });
        }
      },
      template: `
        <div class="k-block-type-nm-griglia-testi" :class="bgClass" @click="open">
          <div class="k-block-type-nm-griglia-testi-grid">
            <div v-for="(card, idx) in cards" :key="idx" class="k-block-type-nm-griglia-testi-item">
              <div class="k-block-type-nm-griglia-testi-title">{{ card.title }}</div>
              <div class="k-block-type-nm-griglia-testi-body" v-html="card.html" />
            </div>
          </div>
        </div>
      `
    },

    "twitch-live": {
      computed: {
        channelLabel() {
          const ch = (this.content.channel || "").trim();
          return ch ? "Twitch Live: " + ch : "Live Twitch (1920 × 1080) — clicca per inserire il canale";
        }
      },
      template: `
        <div class="k-block-type-nm-twitch-live" @click="open">
          <span class="k-block-type-nm-twitch-live-label">{{ channelLabel }}</span>
        </div>
      `
    },

    button: {
      computed: {
        btnStyle() {
          return this.content.style || "green";
        },
        labelText() {
          return this.content.label || "Pulsante CTA";
        },
        linkText() {
          return this.content.link || "";
        }
      },
      template: `
        <div class="k-block-type-nm-button" @click="open">
          <span class="k-block-type-nm-button-pill" :class="'is-' + btnStyle">
            {{ labelText }}
          </span>
          <span v-if="linkText" class="k-block-type-nm-button-link">
            {{ linkText }}
          </span>
        </div>
      `
    },

    card: {
      computed: {
        imageUrl() {
          const img = this.content.image && this.content.image[0];
          return img ? img.url : null;
        },
        cardStyle() {
          return this.content.style || "white";
        }
      },
      template: `
        <div
          class="k-block-type-nm-card"
          :class="'is-' + cardStyle"
          @click="open"
        >
          <div v-if="imageUrl" class="k-block-type-nm-card-media">
            <img :src="imageUrl" alt="" />
          </div>
          <div class="k-block-type-nm-card-body">
            <span v-if="content.badge" class="k-block-type-nm-card-badge">
              {{ content.badge }}
            </span>
            <div class="k-block-type-nm-card-title">
              {{ content.title || "Titolo card..." }}
            </div>
            <div v-if="content.subtitle" class="k-block-type-nm-card-subtitle">
              {{ content.subtitle }}
            </div>
            <div
              v-if="content.text"
              class="k-block-type-nm-card-text"
              v-html="content.text"
            />
            <div v-if="content.link" class="k-block-type-nm-card-link">
              {{ content.linkLabel || "Scopri di più" }} →
            </div>
          </div>
        </div>
      `
    }
  }
});
